<?php
// api/logout.php
header("Content-Type: application/json");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

define('INTERVAL_SKIP_SSO_ENFORCE', true);
require_once 'bootstrap.php';

$actorUserId = isset($_SESSION['portal_user_id']) ? (int)$_SESSION['portal_user_id'] : null;
$cookieName = sso_cookie_name();
$rawToken = isset($_COOKIE[$cookieName]) ? (string)$_COOKIE[$cookieName] : '';

if ($rawToken !== '' && preg_match('/^[a-f0-9]{64}$/i', $rawToken)) {
    $tokenHash = hash('sha256', $rawToken);
    try {
        $pdb = portal_db();

        if ($actorUserId === null) {
            $sel = $pdb->prepare("SELECT user_id FROM sso_sessions WHERE token_hash = ? LIMIT 1");
            if ($sel) {
                $sel->bind_param("s", $tokenHash);
                $sel->execute();
                $res = $sel->get_result();
                if ($row = $res->fetch_assoc()) {
                    $actorUserId = (int)$row['user_id'];
                }
                $sel->close();
            }
        }

        $del = $pdb->prepare("DELETE FROM sso_sessions WHERE token_hash = ?");
        if ($del) {
            $del->bind_param("s", $tokenHash);
            $del->execute();
            $del->close();
        }
    } catch (Throwable $e) {
        error_log("Portal SSO logout DB cleanup error: " . $e->getMessage());
    }
}

portal_log_audit($actorUserId, 'logout', 'session', null, ['app_key' => sso_app_key()]);

sso_clear_cookie();
sso_destroy_local_session();

echo json_encode([
    "success" => true,
    "redirect" => sso_portal_url() . '/login/',
]);
?>
