<?php
// api/bootstrap.php

require_once __DIR__ . '/config.php';
require_once dirname(__DIR__) . '/shared/sso_guard.php';

if (php_sapi_name() === 'cli') {
    return;
}

sso_start_local_session();

if (!defined('INTERVAL_SKIP_SSO_ENFORCE') || INTERVAL_SKIP_SSO_ENFORCE !== true) {
    sso_require_api_access();
}
?>
