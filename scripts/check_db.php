<?php
require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$dbHost = $_ENV['DB_HOST'];
$dbPort = $_ENV['DB_PORT'];
$dbName = $_ENV['DB_DATABASE'];
$dbUser = $_ENV['DB_USERNAME'];
$dbPass = $_ENV['DB_PASSWORD'];
try {
    $pdo = new PDO("mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8", trim($dbUser, '"'), trim($dbPass, '"'));
    $cnt = $pdo->query("select count(*) from information_schema.tables where table_schema=database() and table_name='messages'")->fetchColumn();
    echo "messages table exists? " . ($cnt ? 'yes' : 'no') . PHP_EOL;
    if ($cnt) {
        echo 'messages count: ' . ($pdo->query('select count(*) from messages')->fetchColumn()) . PHP_EOL;
    }
    $cnt2 = $pdo->query("select count(*) from information_schema.tables where table_schema=database() and table_name='tab1'")->fetchColumn();
    echo "tab1 exists? " . ($cnt2 ? 'yes' : 'no') . PHP_EOL;
    if ($cnt2) {
        $rows = $pdo->query('select employee_id,employee_name,eid,department_id from tab1 limit 5')->fetchAll(PDO::FETCH_ASSOC);
        echo 'tab1 sample: ' . json_encode($rows) . PHP_EOL;
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
