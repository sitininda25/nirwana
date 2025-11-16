<?php
// Non-destructive DB inspection script for debugging
$host = '127.0.0.1';
$port = 3307;
$db   = 'sekolah_galerii';
$user = 'root';
$pass = '';
$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    echo "CONNECTION ERROR: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

$queries = [
    "SHOW CREATE TABLE `addresses`",
    "SHOW CREATE TABLE `profiles`",
    "SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
     FROM information_schema.KEY_COLUMN_USAGE
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('addresses','profiles')",
];

foreach ($queries as $q) {
    echo "\n---- QUERY: {$q} ----\n";
    try {
        $stmt = $pdo->query($q);
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        print_r($res);
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . PHP_EOL;
    }
}

echo "\nDone.\n";
