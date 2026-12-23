<?php
// api/admin_signups.php — Retired: Account sign-up requests are managed in Claflin Unified Portal.
header("Content-Type: application/json");
require_once 'config.php';

$portalUrl = rtrim(interval_env('PORTAL_URL', 'https://portal.claflin.com'), '/');

http_response_code(410);
echo json_encode([
    "success" => false,
    "code" => "MOVED_TO_PORTAL",
    "message" => "Sign-up request management has moved to the Claflin Portal.",
    "portal_url" => $portalUrl . "/",
]);
?>
