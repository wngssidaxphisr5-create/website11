<?php
// สร้างฐานข้อมูลและตาราง users (admin/user)
$db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user'
)");
// เพิ่ม admin ถ้ายังไม่มี
$stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute(['admin']);
if (!$stmt->fetch()) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $db->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)')->execute(['admin', $hash, 'admin']);
}
echo 'Database initialized';
