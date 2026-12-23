<?php
// api/check_session.php
header("Content-Type: application/json");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

define('INTERVAL_SKIP_SSO_ENFORCE', true);
require_once 'bootstrap.php';

$result = sso_validate();

if ($result['status'] === 'authorized') {
    echo json_encode([
        "success" => true,
        "portal_url" => sso_portal_url() . '/',
        "user" => [
            "id" => $result['user']['id'],
            "username" => $result['user']['username'],
            "role" => $result['user']['role'],
            "display" => $result['user']['display'],
            "email" => $result['user']['email'],
        ],
    ]);
    exit;
}

if ($result['status'] === 'no_access') {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "code" => "NO_ACCESS",
        "message" => "You do not have access to Interval.",
    ]);
    exit;
}

$selfOrigin = (sso_is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$returnUrl = (strpos($referer, $selfOrigin . '/') === 0 || $referer === $selfOrigin)
    ? $referer
    : $selfOrigin . '/';
echo json_encode([
    "success" => false,
    "redirect" => sso_login_redirect_url($returnUrl),
]);
?>
