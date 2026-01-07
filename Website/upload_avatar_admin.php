<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $target = __DIR__ . '/uploads/avatar.jpg';
            move_uploaded_file($file['tmp_name'], $target);
            header('Location: about.php?upload=success');
            exit();
        } else {
            header('Location: about.php?upload=typeerror');
            exit();
        }
    } else {
        header('Location: about.php?upload=error');
        exit();
    }
}
