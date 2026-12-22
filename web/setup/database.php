
<?php
if (basename($_SERVER['SCRIPT_FILENAME']) == basename(__FILE__)) {
    die('Unauthorized');
}

$host = getenv('MYSQLHOST');
$name = getenv('MYSQLDATABASE');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');
$port = getenv('MYSQLPORT') ?: '3306';

define('ERROR_MESSAGE', 'Failed to connect to database!');

try {
    if (!$host || !$name || !$user || !$pass) {
        throw new RuntimeException('Missing one or more Railway database variables.');
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";

    $db = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

} catch (Throwable $e) {
    error_log('DATABASE ERROR: ' . $e->getMessage());
    die('Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
