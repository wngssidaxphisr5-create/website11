<?php
// upload_avatar.php: รับไฟล์อัปโหลดและอัปเดตรูปโปรไฟล์
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
require_once 'db.php';

$user = $_SESSION['user'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $newName = 'avatar_' . $user . '_' . time() . '.' . $ext;
            $target = 'uploads/' . $newName;
            if (!is_dir('uploads')) mkdir('uploads', 0777, true);
            if (move_uploaded_file($file['tmp_name'], $target)) {
                // update db
                $stmt = $pdo->prepare('UPDATE users SET avatar = ? WHERE username = ?');
                $stmt->execute([$target, $user]);
                $success = 'อัปโหลดรูปโปรไฟล์สำเร็จ!';
            } else {
                $error = 'อัปโหลดไฟล์ไม่สำเร็จ';
            }
        } else {
            $error = 'อนุญาตเฉพาะไฟล์ jpg, jpeg, png, gif เท่านั้น';
        }
    } else {
        $error = 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์';
    }
}
header('Location: profile.php');
exit();
