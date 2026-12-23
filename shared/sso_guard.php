<?php
// shared/sso_guard.php
// Claflin Unified Portal SSO validation & local session management for Interval

if (defined('INTERVAL_SSO_GUARD_LOADED')) {
    return;
}
define('INTERVAL_SSO_GUARD_LOADED', true);

require_once dirname(__DIR__) . '/api/config.php';

if (!defined('INTERVAL_SESSION_MAX_TTL')) {
    define('INTERVAL_SESSION_MAX_TTL', 14400); // 4 hours
}

function sso_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
        return true;
    }
    return false;
}

function sso_portal_url(): string
{
    return rtrim(interval_env('PORTAL_URL', 'https://portal.claflin.com'), '/');
}

function sso_app_key(): string
{
    return interval_env('PORTAL_APP_KEY', 'interval');
}

function sso_cookie_name(): string
{
    return interval_env('SSO_COOKIE_NAME', 'CLAFLIN_SSO');
}

function sso_cookie_domain(): string
{
    return trim(interval_env('SSO_COOKIE_DOMAIN', ''));
}

function sso_current_url(): string
{
    $scheme = sso_is_https() ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    return $scheme . '://' . $host . $uri;
}

function sso_login_redirect_url(?string $returnUrl = null): string
{
    $base = sso_portal_url() . '/login/';
    if ($returnUrl !== null && $returnUrl !== '') {
        return $base . '?return=' . rawurlencode($returnUrl);
    }
    return $base;
}

function sso_start_local_session(): void
{
    if (php_sapi_name() === 'cli') {
        return;
    }

    if (session_status() === PHP_SESSION_NONE) {
        @ini_set('session.use_strict_mode', '1');
        @ini_set('session.cookie_httponly', '1');
        @ini_set('session.gc_maxlifetime', (string)INTERVAL_SESSION_MAX_TTL);

        session_name('INTERVAL_SESS');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => sso_is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    // Enforce 4-hour max local session cap
    if (isset($_SESSION['_interval_started_at'])) {
        if ((time() - (int)$_SESSION['_interval_started_at']) > INTERVAL_SESSION_MAX_TTL) {
            $_SESSION = [];
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
        }
    }
}

function sso_destroy_local_session(): void
{
    if (php_sapi_name() === 'cli') {
        return;
    }

    if (session_status() === PHP_SESSION_NONE) {
        sso_start_local_session();
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        $cookieOpts = [
            'expires' => time() - 3600,
            'path' => $params['path'] ?: '/',
            'secure' => sso_is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ];
        if (!empty($params['domain'])) {
            $cookieOpts['domain'] = $params['domain'];
        }
        setcookie(session_name(), '', $cookieOpts);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function sso_clear_cookie(): void
{
    if (php_sapi_name() === 'cli') {
        return;
    }

    $cookieOpts = [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => sso_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
    $domain = sso_cookie_domain();
    if ($domain !== '') {
        $cookieOpts['domain'] = $domain;
    }
    setcookie(sso_cookie_name(), '', $cookieOpts);
}

/**
 * Validates the Claflin Portal SSO cookie against portal_db() on every request.
 *
 * Returns:
 *   ['status' => 'authorized', 'user' => [...]]
 *   ['status' => 'no_access',  'user' => null]
 *   ['status' => 'unauthenticated', 'user' => null]
 */
function sso_validate(): array
{
    static $cachedResult = null;
    if ($cachedResult !== null) {
        return $cachedResult;
    }

    sso_start_local_session();

    $cookieName = sso_cookie_name();
    $rawToken = isset($_COOKIE[$cookieName]) ? (string)$_COOKIE[$cookieName] : '';

    if ($rawToken === '' || !preg_match('/^[a-f0-9]{64}$/i', $rawToken)) {
        sso_destroy_local_session();
        $cachedResult = ['status' => 'unauthenticated', 'user' => null];
        return $cachedResult;
    }

    $tokenHash = hash('sha256', $rawToken);
    $appKey = sso_app_key();
    $pdb = portal_db();

    $sql = "SELECT
                s.user_id AS portal_user_id,
                TIMESTAMPDIFF(SECOND, s.last_seen_at, NOW()) AS last_seen_age,
                u.username,
                u.email,
                u.display_name,
                u.active AS user_active,
                u.must_change_password,
                a.active AS app_active,
                uaa.can_view,
                uaa.role AS app_role,
                uaa.app_user_id
            FROM sso_sessions s
            INNER JOIN users u ON u.id = s.user_id
            INNER JOIN apps a ON a.app_key = ?
            LEFT JOIN user_app_access uaa ON uaa.user_id = u.id AND uaa.app_key = a.app_key
            WHERE s.token_hash = ?
              AND s.expires_at > NOW()
            LIMIT 1";

    $stmt = $pdb->prepare($sql);
    if (!$stmt) {
        error_log("SSO validation prepare failed: " . $pdb->error);
        sso_destroy_local_session();
        $cachedResult = ['status' => 'unauthenticated', 'user' => null];
        return $cachedResult;
    }

    $stmt->bind_param("ss", $appKey, $tokenHash);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (
        !$row ||
        (int)$row['user_active'] !== 1 ||
        (int)$row['must_change_password'] !== 0 ||
        (int)$row['app_active'] !== 1
    ) {
        sso_destroy_local_session();
        $cachedResult = ['status' => 'unauthenticated', 'user' => null];
        return $cachedResult;
    }

    // Throttle last_seen_at updates to at most once every 60 seconds
    $lastSeenAge = $row['last_seen_age'];
    if ($lastSeenAge === null || (int)$lastSeenAge >= 60) {
        $upd = $pdb->prepare("UPDATE sso_sessions SET last_seen_at = NOW() WHERE token_hash = ?");
        if ($upd) {
            $upd->bind_param("s", $tokenHash);
            $upd->execute();
            $upd->close();
        }
    }

    // Authenticated in Portal, but not granted access to Interval
    if ((int)($row['can_view'] ?? 0) !== 1) {
        sso_destroy_local_session();
        $cachedResult = ['status' => 'no_access', 'user' => null];
        return $cachedResult;
    }

    $portalUserId = (int)$row['portal_user_id'];
    $intervalUserId = !empty($row['app_user_id']) ? (int)$row['app_user_id'] : $portalUserId;
    $username = (string)$row['username'];
    $displayName = !empty($row['display_name']) ? (string)$row['display_name'] : $username;
    $role = !empty($row['app_role']) ? (string)$row['app_role'] : 'Viewer';
    $email = (string)($row['email'] ?? '');

    // Rotate local session ID if user identity changed
    if (isset($_SESSION['portal_user_id']) && (int)$_SESSION['portal_user_id'] !== $portalUserId) {
        session_regenerate_id(true);
        $_SESSION = [];
    }

    if (empty($_SESSION['_interval_started_at'])) {
        $_SESSION['_interval_started_at'] = time();
    }

    $_SESSION['user_id'] = $intervalUserId;
    $_SESSION['portal_user_id'] = $portalUserId;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    $_SESSION['display_name'] = $displayName;
    $_SESSION['email'] = $email;

    $cachedResult = [
        'status' => 'authorized',
        'user' => [
            'id' => $intervalUserId,
            'portal_user_id' => $portalUserId,
            'username' => $username,
            'role' => $role,
            'display' => $displayName,
            'email' => $email,
        ],
    ];
    return $cachedResult;
}

function sso_render_no_access_page(): void
{
    $portalUrl = htmlspecialchars(sso_portal_url() . '/', ENT_QUOTES, 'UTF-8');
    $logoutUrl = htmlspecialchars(sso_portal_url() . '/api/logout.php', ENT_QUOTES, 'UTF-8');

    http_response_code(403);
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Access Restricted — Interval by Claflin</title>
<link rel="icon" type="image/svg+xml" href="favicon.svg?v=3">
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#05294B;
    font-family:'Open Sans','Segoe UI',sans-serif;
    color:#333333;
    padding:24px;
  }
  .card{
    background:#ffffff;
    border-radius:12px;
    padding:44px 40px;
    max-width:460px;
    width:100%;
    text-align:center;
    box-shadow:0 16px 40px rgba(0,0,0,.28);
  }
  .badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:56px;
    height:56px;
    border-radius:50%;
    background:#eef4fa;
    color:#05294B;
    margin-bottom:20px;
  }
  h1{
    font-size:1.5rem;
    color:#05294B;
    margin-bottom:10px;
    font-weight:700;
  }
  p{
    font-size:.95rem;
    color:#5a6268;
    line-height:1.6;
    margin-bottom:24px;
  }
  .btn-primary{
    display:inline-block;
    width:100%;
    padding:12px 20px;
    background:#05294B;
    color:#ffffff;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    font-size:.95rem;
    transition:background .15s ease;
    margin-bottom:16px;
  }
  .btn-primary:hover{background:#031f3b}
  .links{
    display:flex;
    justify-content:center;
    gap:20px;
    font-size:.85rem;
    padding-top:14px;
    border-top:1px solid #e9ecef;
  }
  .links a{
    color:#05294B;
    text-decoration:none;
    font-weight:600;
  }
  .links a:hover{text-decoration:underline}
</style>
</head>
<body>
  <div class="card">
    <div class="badge" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
      </svg>
    </div>
    <h1>Access Restricted</h1>
    <p>You don't currently have access to Interval. If you believe you should have access, please contact support or return to the Claflin Portal.</p>
    <a class="btn-primary" href="{$portalUrl}">Back to Portal</a>
    <div class="links">
      <a href="mailto:support@claflin.com">support@claflin.com</a>
      <a href="{$logoutUrl}">Sign Out</a>
    </div>
  </div>
</body>
</html>
HTML;
    exit;
}

/**
 * Enforces Portal SSO access for full-page HTML loads (e.g. index.php).
 */
function sso_require_page_access(): array
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $result = sso_validate();

    if ($result['status'] === 'unauthenticated') {
        $redirect = sso_login_redirect_url(sso_current_url());
        header('Location: ' . $redirect, true, 302);
        exit;
    }

    if ($result['status'] === 'no_access') {
        sso_render_no_access_page();
    }

    return $result['user'];
}

/**
 * Enforces Portal SSO access for JSON API endpoints.
 */
function sso_require_api_access(): array
{
    $result = sso_validate();

    if ($result['status'] === 'unauthenticated') {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized',
        ]);
        exit;
    }

    if ($result['status'] === 'no_access') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'code' => 'NO_ACCESS',
            'message' => 'You do not have access to Interval.',
        ]);
        exit;
    }

    return $result['user'];
}
?>
