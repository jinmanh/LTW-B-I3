<?php

if (!defined('BASE_URL')) {
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base_path = preg_replace('/(\/admin|\/student)$/', '', $script_dir);
    define('BASE_URL', rtrim($base_path, '/'));
}

$db_host = getenv('QLSV_DB_HOST') ?: '127.0.0.1';
$db_port = getenv('QLSV_DB_PORT') ?: '3306';
$db_name = getenv('QLSV_DB_NAME') ?: 'qlsv_db';
$db_user = getenv('QLSV_DB_USER');
$db_pass = getenv('QLSV_DB_PASS');

if ($db_user === false || $db_pass === false) {
    die('Set QLSV_DB_USER and QLSV_DB_PASS in the PHP environment.');
}

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
