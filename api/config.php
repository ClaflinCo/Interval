<?php
// api/config.php

if (defined('INTERVAL_CONFIG_LOADED')) {
    return;
}
define('INTERVAL_CONFIG_LOADED', true);

// Ensure correct timezone matching frontend logic
date_default_timezone_set('America/New_York');

// Load environment variables from one folder above public_html first, falling back to repo root
$envCandidates = [
    dirname(__DIR__, 2) . '/.env',
    dirname(__DIR__) . '/.env',
];

foreach ($envCandidates as $envPath) {
    if (is_file($envPath) && is_readable($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines !== false) {
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') {
                    continue;
                }
                if (strpos($line, '=') !== false) {
                    list($key, $val) = explode('=', $line, 2);
                    $key = trim($key);
                    $val = trim($val);
                    if (strlen($val) >= 2) {
                        $first = $val[0];
                        $last = $val[strlen($val) - 1];
                        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                            $val = substr($val, 1, -1);
                        }
                    }
                    if ($key !== '') {
                        putenv("{$key}={$val}");
                        $_ENV[$key] = $val;
                        $_SERVER[$key] = $val;
                    }
                }
            }
        }
        break;
    }
}

if (!function_exists('interval_env')) {
    function interval_env(string $key, string $default = ''): string
    {
        $val = getenv($key);
        if ($val === false || $val === '') {
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return (string)$_ENV[$key];
            }
            return $default;
        }
        return (string)$val;
    }
}

// Primary Interval application database connection ($conn)
$host   = interval_env('DB_HOST', 'localhost');
$port   = (int)interval_env('DB_PORT', '3306');
$user   = interval_env('DB_USER', '');
$pass   = interval_env('DB_PASS', '');
$dbname = interval_env('DB_NAME', '');

$conn = @new mysqli($host, $user, $pass, $dbname, $port > 0 ? $port : 3306);

if ($conn->connect_error) {
    error_log("Interval Database Connection Failed: " . $conn->connect_error);
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        header("Content-Type: application/json");
        echo json_encode(["success" => false, "message" => "Server error"]);
    }
    exit;
}

$conn->set_charset("utf8mb4");
$GLOBALS['conn'] = $conn;

if (!function_exists('portal_db')) {
    /**
     * Returns the shared MySQLi connection to the Claflin Portal SSO database.
     */
    function portal_db(): mysqli
    {
        static $portalConn = null;

        if ($portalConn instanceof mysqli) {
            return $portalConn;
        }

        $pHost = interval_env('PORTAL_DB_HOST', 'localhost');
        $pPort = (int)interval_env('PORTAL_DB_PORT', '3306');
        $pUser = interval_env('PORTAL_DB_USER', '');
        $pPass = interval_env('PORTAL_DB_PASS', '');
        $pName = interval_env('PORTAL_DB_NAME', '');

        $portalConn = @new mysqli($pHost, $pUser, $pPass, $pName, $pPort > 0 ? $pPort : 3306);

        if ($portalConn->connect_error) {
            error_log("Portal SSO Database Connection Failed: " . $portalConn->connect_error);
            if (php_sapi_name() !== 'cli') {
                http_response_code(503);
                header("Content-Type: application/json");
                echo json_encode(["success" => false, "message" => "Authentication service unavailable"]);
            }
            exit;
        }

        $portalConn->set_charset("utf8mb4");
        return $portalConn;
    }
}

if (!function_exists('portal_log_audit')) {
    /**
     * Best-effort write to Portal's audit_log table. Never throws or aborts requests.
     */
    function portal_log_audit(
        ?int $actorUserId,
        string $action,
        ?string $targetType = null,
        ?string $targetId = null,
        ?array $details = null
    ): void {
        try {
            $pdb = portal_db();
            $detailsJson = $details !== null ? json_encode($details, JSON_UNESCAPED_SLASHES) : null;
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
            if ($ip !== null && strlen($ip) > 45) {
                $ip = substr($ip, 0, 45);
            }

            $stmt = $pdb->prepare(
                "INSERT INTO audit_log (actor_user_id, action, target_type, target_id, details, ip_address)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            if (!$stmt) {
                return;
            }
            $stmt->bind_param("isssss", $actorUserId, $action, $targetType, $targetId, $detailsJson, $ip);
            $stmt->execute();
            $stmt->close();
        } catch (Throwable $e) {
            error_log("Portal audit log write failed: " . $e->getMessage());
        }
    }
}
?>
