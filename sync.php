<?php
/**
 * sync.php
 *
 * Drops every table and view in the staging database, recreates the Interval
 * schema, and seeds fictitious test data.
 *
 * Execution: CLI only (php sync.php --yes).
 * Refuses to run against any database other than the configured staging database.
 * Reads STAGING_ADMIN_USER and STAGING_ADMIN_PASS from .env.
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "403 Forbidden - CLI only.\n";
    exit(1);
}
if (!in_array('--yes', $argv ?? [], true)) {
    echo "Refusing to run without --yes. This DROPS EVERYTHING in the staging database.\nUsage: php sync.php --yes\n";
    exit(1);
}

$configPath = file_exists(__DIR__ . '/api/config.php')
    ? __DIR__ . '/api/config.php'
    : __DIR__ . '/config.php';

if (!file_exists($configPath)) {
    http_response_code(500);
    echo "Error: Could not locate api/config.php.\n";
    exit(1);
}

require_once $configPath;

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    echo "Error: Database connection failed.\n";
    exit(1);
}

function log_line(string $msg): void {
    echo $msg . "\n";
}

function exec_sql(mysqli $conn, string $sql, string $label): void {
    if (!$conn->query($sql)) {
        throw new RuntimeException("Failed during [$label]: " . $conn->error);
    }
}

log_line("=== INTERVAL DATABASE SYNC (DROP & RECREATE) START ===");

try {
    // 0. Pre-flight checks
    define('STAGING_DB_NAME', 'u370251679_staging');
    $dbRes = $conn->query("SELECT DATABASE()");
    if (!$dbRes) {
        throw new RuntimeException("Failed to determine connected database: " . $conn->error);
    }
    $dbRow = $dbRes->fetch_row();
    $dbRes->free();
    $currentDb = $dbRow[0] ?? null;
    if ($currentDb !== STAGING_DB_NAME) {
        throw new RuntimeException("Refusing to run: connected database is not the staging database. Nothing was changed.");
    }

    $adminUser = getenv('STAGING_ADMIN_USER');
    $adminPass = getenv('STAGING_ADMIN_PASS');
    if ($adminUser === false || $adminUser === '' || $adminPass === false || $adminPass === '') {
        throw new RuntimeException("STAGING_ADMIN_USER and STAGING_ADMIN_PASS must be set and non-empty in .env.");
    }
    if (strlen($adminUser) > 50) {
        throw new RuntimeException("STAGING_ADMIN_USER must not exceed 50 characters.");
    }
    if (strlen($adminPass) < 12) {
        throw new RuntimeException("STAGING_ADMIN_PASS must be at least 12 characters.");
    }
    $adminHash = password_hash($adminPass, PASSWORD_BCRYPT);
    unset($adminPass);
    if ($adminHash === false) {
        throw new RuntimeException("Failed to hash STAGING_ADMIN_PASS.");
    }

    exec_sql($conn, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO'", 'SET SQL_MODE');
    exec_sql($conn, "SET time_zone = '+00:00'", 'SET time_zone');
    exec_sql($conn, "SET FOREIGN_KEY_CHECKS = 0", 'Disable FOREIGN_KEY_CHECKS');

    // 1. Drop all tables and views
    $tablesRes = $conn->query("SHOW FULL TABLES");
    if (!$tablesRes) {
        throw new RuntimeException("Failed during [SHOW FULL TABLES]: " . $conn->error);
    }
    $objectsToDrop = [];
    while ($row = $tablesRes->fetch_row()) {
        $objectsToDrop[] = [$row[0], $row[1] ?? 'BASE TABLE'];
    }
    $tablesRes->free();

    foreach ($objectsToDrop as [$objName, $objType]) {
        $escapedName = '`' . str_replace('`', '``', $objName) . '`';
        $dropKeyword = (strtoupper($objType) === 'VIEW') ? 'DROP VIEW' : 'DROP TABLE';
        exec_sql($conn, "$dropKeyword IF EXISTS $escapedName", "$dropKeyword $objName");
        log_line("Dropped " . (strtoupper($objType) === 'VIEW' ? 'view' : 'table') . ": $objName");
    }

    // 2. Recreate schema
    $schemaStatements = [
        'account_requests' => "
            CREATE TABLE `account_requests` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `email` varchar(255) NOT NULL,
                `username` varchar(100) NOT NULL,
                `password_hash` varchar(255) NOT NULL,
                `ip_address` varchar(45) NOT NULL,
                `status` varchar(20) NOT NULL DEFAULT 'Pending',
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'admin_reports' => "
            CREATE TABLE `admin_reports` (
                `id` varchar(50) NOT NULL,
                `username` varchar(100) NOT NULL,
                `details` text NOT NULL,
                `status` varchar(20) NOT NULL DEFAULT 'Pending',
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `resolved_by` varchar(100) DEFAULT NULL,
                `resolved_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'login_attempts' => "
            CREATE TABLE `login_attempts` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `ip_address` varchar(45) NOT NULL,
                `username` varchar(100) NOT NULL,
                `attempt_time` timestamp NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `idx_ip_time` (`ip_address`, `attempt_time`),
                KEY `idx_user_time` (`username`, `attempt_time`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'notifications' => "
            CREATE TABLE `notifications` (
                `id` varchar(50) NOT NULL,
                `username` varchar(100) NOT NULL,
                `type` varchar(20) NOT NULL,
                `title` varchar(255) NOT NULL,
                `msg` text NOT NULL,
                `month` varchar(20) DEFAULT NULL,
                `is_read` tinyint(1) NOT NULL DEFAULT 0,
                `is_completed` tinyint(1) NOT NULL DEFAULT 0,
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `idx_username` (`username`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'projects' => "
            CREATE TABLE `projects` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `name` varchar(100) NOT NULL,
                `customer` varchar(100) DEFAULT NULL,
                `duration` int(11) DEFAULT 1,
                `allotment` decimal(10,2) NOT NULL DEFAULT 0.00,
                `assigned` text DEFAULT NULL,
                `start_month` varchar(20) DEFAULT NULL,
                `created_by` varchar(100) DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `services` text DEFAULT NULL,
                `subscription_hours` text DEFAULT NULL,
                `completed` tinyint(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`),
                UNIQUE KEY `name` (`name`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'project_allotments' => "
            CREATE TABLE `project_allotments` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `month` varchar(20) NOT NULL,
                `project` varchar(100) NOT NULL,
                `allotment` decimal(10,2) NOT NULL DEFAULT 0.00,
                `updated_by` varchar(100) DEFAULT NULL,
                `assigned` text DEFAULT NULL,
                `customer` varchar(100) DEFAULT NULL,
                `duration` int(11) DEFAULT 1,
                `created_by` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_month_project` (`month`, `project`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'project_change_requests' => "
            CREATE TABLE `project_change_requests` (
                `id` varchar(50) NOT NULL,
                `supervisor` varchar(100) NOT NULL,
                `project` varchar(100) NOT NULL,
                `request_type` varchar(100) NOT NULL,
                `details` text NOT NULL,
                `status` varchar(20) NOT NULL DEFAULT 'Pending',
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `resolved_by` varchar(100) DEFAULT NULL,
                `resolved_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'services' => "
            CREATE TABLE `services` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `service` varchar(100) NOT NULL,
                `created_by` varchar(100) DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `is_subscription` tinyint(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`),
                UNIQUE KEY `service` (`service`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'tickets' => "
            CREATE TABLE `tickets` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `ticket_code` varchar(30) DEFAULT NULL,
                `user_name` varchar(100) NOT NULL,
                `user_email` varchar(100) NOT NULL,
                `category_name` varchar(50) NOT NULL,
                `service_affected` varchar(50) NOT NULL,
                `description` text NOT NULL,
                `work_impact` text DEFAULT NULL,
                `urgency` varchar(30) DEFAULT 'Unassigned',
                `status` varchar(50) DEFAULT 'Needs Staff & Priority',
                `assignee` varchar(100) DEFAULT 'Unassigned',
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `completed_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `ticket_code` (`ticket_code`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'time_entries' => "
            CREATE TABLE `time_entries` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `submitted_by` varchar(50) NOT NULL,
                `project` varchar(100) NOT NULL,
                `entry_date` date NOT NULL,
                `check_in` varchar(10) NOT NULL,
                `check_out` varchar(10) NOT NULL,
                `staff_attended` varchar(255) DEFAULT NULL,
                `hours_override` decimal(10,2) DEFAULT NULL,
                `status` varchar(50) DEFAULT NULL,
                `client_contact` varchar(255) DEFAULT NULL,
                `notes` text DEFAULT NULL,
                `approval_status` varchar(20) NOT NULL DEFAULT 'Pending',
                `edit_of_id` int(11) DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `services` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `edit_of_id` (`edit_of_id`),
                CONSTRAINT `time_entries_ibfk_1` FOREIGN KEY (`edit_of_id`) REFERENCES `time_entries` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
        'users' => "
            CREATE TABLE `users` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `username` varchar(50) NOT NULL,
                `password_hash` varchar(255) NOT NULL,
                `role` varchar(20) NOT NULL DEFAULT 'Viewer',
                `display_name` varchar(100) DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT current_timestamp(),
                `email` varchar(255) NOT NULL,
                `hourly_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
                `active` tinyint(1) NOT NULL DEFAULT 1,
                PRIMARY KEY (`id`),
                UNIQUE KEY `username` (`username`),
                UNIQUE KEY `email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci
        ",
    ];

    foreach ($schemaStatements as $table => $ddl) {
        exec_sql($conn, $ddl, "CREATE TABLE $table");
        log_line("Created table: $table");
    }

    exec_sql($conn, "SET FOREIGN_KEY_CHECKS = 1", 'Enable FOREIGN_KEY_CHECKS');

    // 3. Seed minimal testing data
    $conn->begin_transaction();

    // 3a. Staging Admin user
    $userStmt = $conn->prepare(
        "INSERT INTO users (username, password_hash, role, display_name, email, hourly_rate, active) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$userStmt) {
        throw new RuntimeException("Prepare users insert failed: " . $conn->error);
    }

    $role = 'Admin';
    $displayName = 'Staging Admin';
    $email = 'test@interval.local';
    $hourlyRate = 0.00;
    $active = 1;
    $userStmt->bind_param("sssssdi", $adminUser, $adminHash, $role, $displayName, $email, $hourlyRate, $active);
    if (!$userStmt->execute()) {
        throw new RuntimeException("Insert user [$adminUser] failed: " . $userStmt->error);
    }
    log_line("Seeded user: $adminUser (role: $role)");
    $userStmt->close();

    // 3b. Default services
    $defaultServices = [
        ['vCIO', 'System', 0],
        ['Shadow IT', 'System', 0],
        ['Professional Services', 'System', 0],
        ['Network Admin', 'System', 0],
        ['IT Project Manager', 'System', 0],
    ];

    $serviceStmt = $conn->prepare(
        "INSERT INTO services (service, created_by, is_subscription) VALUES (?, ?, ?)"
    );
    if (!$serviceStmt) {
        throw new RuntimeException("Prepare services insert failed: " . $conn->error);
    }

    foreach ($defaultServices as [$serviceName, $createdBy, $isSub]) {
        $serviceStmt->bind_param("ssi", $serviceName, $createdBy, $isSub);
        if (!$serviceStmt->execute()) {
            throw new RuntimeException("Insert service [$serviceName] failed: " . $serviceStmt->error);
        }
        log_line("Seeded service: $serviceName");
    }
    $serviceStmt->close();

    // 3c. Default projects & 12-month allotments
    $defaultProjects = [
        [
            'name' => 'vCIO Retainer',
            'customer' => 'Thrive LLC',
            'duration' => 12,
            'allotment' => 30.00,
            'assigned' => 'admin, employee',
            'start_month' => 'January',
            'created_by' => 'admin',
            'services' => 'vCIO, Professional Services',
            'subscription_hours' => null,
            'completed' => 0,
        ],
        [
            'name' => 'Network Admin Support',
            'customer' => 'Netlink LLC',
            'duration' => 6,
            'allotment' => 40.00,
            'assigned' => 'admin, employee',
            'start_month' => 'January',
            'created_by' => 'admin',
            'services' => 'Network Admin, Professional Services',
            'subscription_hours' => null,
            'completed' => 0,
        ],
    ];

    foreach ($defaultProjects as &$p) {
        $p['assigned'] = $adminUser;
        $p['created_by'] = $adminUser;
    }
    unset($p);

    $projStmt = $conn->prepare(
        "INSERT INTO projects (name, customer, duration, allotment, assigned, start_month, created_by, services, subscription_hours, completed)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$projStmt) {
        throw new RuntimeException("Prepare projects insert failed: " . $conn->error);
    }

    $allotStmt = $conn->prepare(
        "INSERT INTO project_allotments (month, project, allotment, updated_by, assigned, customer, duration, created_by)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$allotStmt) {
        throw new RuntimeException("Prepare project_allotments insert failed: " . $conn->error);
    }

    $months = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ];

    foreach ($defaultProjects as $proj) {
        $projStmt->bind_param(
            "ssidsssssi",
            $proj['name'],
            $proj['customer'],
            $proj['duration'],
            $proj['allotment'],
            $proj['assigned'],
            $proj['start_month'],
            $proj['created_by'],
            $proj['services'],
            $proj['subscription_hours'],
            $proj['completed']
        );
        if (!$projStmt->execute()) {
            throw new RuntimeException("Insert project [{$proj['name']}] failed: " . $projStmt->error);
        }
        log_line("Seeded project: {$proj['name']} (customer: {$proj['customer']})");

        $startIndex = array_search($proj['start_month'], $months, true);
        if ($startIndex === false) {
            $startIndex = 0;
        }

        $activeMonths = [];
        for ($i = 0; $i < $proj['duration']; $i++) {
            $activeMonths[] = $months[($startIndex + $i) % 12];
        }

        foreach ($months as $month) {
            $monthAllotment = in_array($month, $activeMonths, true) ? $proj['allotment'] : 0.00;
            $allotStmt->bind_param(
                "ssdsssis",
                $month,
                $proj['name'],
                $monthAllotment,
                $proj['created_by'],
                $proj['assigned'],
                $proj['customer'],
                $proj['duration'],
                $proj['created_by']
            );
            if (!$allotStmt->execute()) {
                throw new RuntimeException("Insert allotment [{$proj['name']} - $month] failed: " . $allotStmt->error);
            }
        }
        log_line("Seeded 12 monthly allotments for: {$proj['name']}");
    }

    $projStmt->close();
    $allotStmt->close();

    $conn->commit();
    log_line("=== INTERVAL DATABASE SYNC COMPLETE ===");
} catch (Throwable $e) {
    if (isset($conn) && $conn instanceof mysqli) {
        @$conn->rollback();
        @$conn->query("SET FOREIGN_KEY_CHECKS = 1");
    }
    http_response_code(500);
    log_line("ERROR: " . $e->getMessage());
    exit(1);
}
