<?php
/**
 * Creates the database and the brix_aov_leads table from database/schema.sql,
 * using the DB_* values in .env. Command line only:
 *
 *   php database/setup.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BRIX_APP', true);
require dirname(__DIR__) . '/config/env.php';

$host = env('DB_HOST', '127.0.0.1');
$port = env('DB_PORT', '3306');
$name = env('DB_NAME', 'brix_aov_calculator');
$user = env('DB_USER', 'root');
$pass = env('DB_PASS', '');

if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
    fwrite(STDERR, "DB_NAME may only contain letters, numbers and underscores.\n");
    exit(1);
}

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "Could not connect to MySQL at {$host}:{$port} as {$user}: {$e->getMessage()}\n");
    exit(1);
}

// Use the schema file, pointed at the database named in .env.
$sql = (string) file_get_contents(__DIR__ . '/schema.sql');
$sql = str_replace('`brix_aov_calculator`', "`{$name}`", $sql);
$sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;

foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
    $pdo->exec($statement);
}

$count = (int) $pdo->query("SELECT COUNT(*) FROM `{$name}`.`brix_aov_leads`")->fetchColumn();
echo "Ready: database `{$name}`, table `brix_aov_leads` ({$count} leads).\n";
