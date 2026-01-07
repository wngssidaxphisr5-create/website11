<?php
// db.php: เชื่อมต่อฐานข้อมูล MySQL ด้วย PDO
$host = 'db'; // ชื่อ host ของ container MySQL ใน docker-compose
$db   = 'meetingdb'; // ชื่อฐานข้อมูล
$user = 'meetinguser'; // ชื่อผู้ใช้จาก docker-compose.yml
$pass = 'meetingpass'; // รหัสผ่านจาก docker-compose.yml
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
