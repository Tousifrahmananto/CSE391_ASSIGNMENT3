<?php
$db = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'database' => getenv('DB_NAME') ?: 'car_workshop',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
];

$local_config = __DIR__ . '/db.local.php';
if (is_file($local_config)) {
    $db = array_merge($db, require $local_config);
}

$conn = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], $db['port']);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
