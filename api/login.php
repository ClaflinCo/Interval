<?php
// api/login.php — Retired: Authentication is handled by Claflin Unified Portal SSO.
header("Content-Type: application/json");
require_once 'config.php';

$portalUrl = rtrim(interval_env('PORTAL_URL', 'https://portal.claflin.com'), '/');

http_response_code(410);
echo json_encode([
    "success" => false,
    "code" => "MOVED_TO_PORTAL",
    "message" => "Direct login has been retired. Please sign in through the Claflin Portal.",
    "redirect" => $portalUrl . "/login/",
]);
?>
