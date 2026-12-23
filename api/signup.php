<?php
// api/signup.php — Retired: Account registration is handled by Claflin Unified Portal.
header("Content-Type: application/json");
require_once 'config.php';

$portalUrl = rtrim(interval_env('PORTAL_URL', 'https://portal.claflin.com'), '/');

http_response_code(410);
echo json_encode([
    "success" => false,
    "code" => "MOVED_TO_PORTAL",
    "message" => "Direct sign-up has been retired. Account provisioning is managed in the Claflin Portal.",
    "redirect" => $portalUrl . "/login/",
]);
?>
