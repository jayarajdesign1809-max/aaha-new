<?php
/**
 * Database connection (PDO) shared by the website and /Admin. Defines $conn.
 * Credentials live in ONE file: includes/private/db-credentials.php
 * (or, if present, ../aaha-private/db-credentials.php outside the web root).
 * Never put passwords in this file or in any page.
 */
if (!function_exists('aaha_db_credentials')) {
    function aaha_db_credentials() {
        foreach ([dirname(__DIR__) . '/aaha-private/db-credentials.php', __DIR__ . '/includes/private/db-credentials.php'] as $f) {
            if (is_file($f)) return require $f;
        }
        throw new RuntimeException('Database credentials file not found.');
    }
}

// Local preview only (php -S / CLI): use an SQLite test database if tools/dev-db.sqlite exists.
// This file lives outside public_html, so it is never present on the live server.
$__devdb = dirname(__DIR__) . '/tools/dev-db.sqlite';
if ((PHP_SAPI === 'cli-server' || PHP_SAPI === 'cli') && is_file($__devdb)) {
    $conn = new PDO('sqlite:' . $__devdb);
} else {
    $__c = aaha_db_credentials();
    $conn = new PDO('mysql:host=' . $__c['host'] . ';dbname=' . $__c['name'] . ';charset=utf8mb4', $__c['user'], $__c['password']);
    unset($__c);
}
unset($__devdb);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
