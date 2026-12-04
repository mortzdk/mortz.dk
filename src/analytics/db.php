<?php
declare(strict_types=1);

// Builds the PDO connection used by the analytics logging functions.
// ANALYTICS_TEST_DSN/USER/PASS override ANALYTICS_DB_DSN/USER/PASS for test runs.
function analytics_pdo(): PDO {
    $dsn = getenv('ANALYTICS_TEST_DSN') ?: getenv('ANALYTICS_DB_DSN');
    $user = getenv('ANALYTICS_TEST_DB_USER') ?: getenv('ANALYTICS_DB_USER');
    $pass = getenv('ANALYTICS_TEST_DB_PASS') ?: getenv('ANALYTICS_DB_PASS');

    return new PDO(
        (string) $dsn,
        $user !== false ? (string) $user : null,
        $pass !== false ? (string) $pass : null,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}
