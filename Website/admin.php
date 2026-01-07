<?php
session_start();
// Handle POST for delete/block/unblock/reset password before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['user_id'])) {
    $db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
    $user_id = intval($_POST['user_id']);
    if ($_POST['action'] === 'delete') {
        $db->prepare('DELETE FROM users WHERE id = ?')->execute([$user_id]);
        $_SESSION['user_action_success'] = 'ลบผู้ใช้งานสำเร็จ!';
    } elseif ($_POST['action'] === 'block') {
        $db->prepare('UPDATE users SET is_blocked = 1 WHERE id = ?')->execute([$user_id]);
        $_SESSION['user_action_success'] = 'บล็อกผู้ใช้งานสำเร็จ!';
    } elseif ($_POST['action'] === 'unblock') {
        $db->prepare('UPDATE users SET is_blocked = 0 WHERE id = ?')->execute([$user_id]);
        $_SESSION['user_action_success'] = 'ปลดบล็อกผู้ใช้งานสำเร็จ!';
    } elseif ($_POST['action'] === 'resetpw' && !empty($_POST['new_password'])) {
        $new_password = $_POST['new_password'];
        if (strlen($new_password) < 4) {
            $_SESSION['user_action_success'] = 'รหัสผ่านใหม่ต้องมีอย่างน้อย 4 ตัวอักษร';
        } else {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $db->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hash, $user_id]);
            $_SESSION['user_action_success'] = 'รีเซ็ตรหัสผ่านสำเร็จ!';
        }
    }
    header('Location: admin.php');
    exit();
}
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
// จัดการ POST เพิ่มผู้ใช้ใหม่ ก่อน output ใด ๆ
$add_user_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $new_username = trim($_POST['new_username'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $new_role = $_POST['new_role'] ?? 'user';
    if (strlen($new_username) < 3 || strlen($new_password) < 4) {
        $add_user_msg = '<div class="bg-red-900 text-red-200 p-2 rounded mb-2 text-center">ชื่อผู้ใช้หรือรหัสผ่านสั้นเกินไป</div>';
    } else {
        $db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
        $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$new_username]);
        if ($stmt->fetch()) {
            $add_user_msg = '<div class="bg-red-900 text-red-200 p-2 rounded mb-2 text-center">ชื่อผู้ใช้นี้ถูกใช้แล้ว</div>';
        } else {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $stmt->execute([$new_username, $hash, $new_role]);
            $_SESSION['add_user_success'] = true;
            header('Location: admin.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900 font-sans">
<?php include 'navbar.php'; ?>
    <!-- Toast แจ้งเตือนเพิ่มผู้ใช้สำเร็จ (ขวาบน เหมือน index.php) -->
    <?php 
$toastMsg = '';
if (!empty($_SESSION['add_user_success'])) {
    $toastMsg = 'เพิ่มผู้ใช้งานใหม่สำเร็จ!';
    unset($_SESSION['add_user_success']);
} elseif (!empty($_SESSION['user_action_success'])) {
    $toastMsg = $_SESSION['user_action_success'];
    unset($_SESSION['user_action_success']);
}
if ($toastMsg): ?>
<div id="toast-success" class="fixed top-20 right-6 z-50 flex items-center w-auto max-w-xs p-4 border border-green-300 bg-white text-green-800 rounded-xl shadow-2xl animate-fade-in-out" role="alert" style="font-family: 'Noto Sans Thai', sans-serif;">
    <svg class="w-7 h-7 mr-3 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2.5" fill="#d1fae5"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 12.5l2.5 2.5 5-5" stroke="#10b981" stroke-width="2.5"/></svg>
    <span class="font-semibold text-base"><?php echo htmlspecialchars($toastMsg); ?></span>
</div>
<script>
    setTimeout(function() {
        var toast = document.getElementById('toast-success');
        if (toast) toast.style.display = 'none';
    }, 2500);
</script>
<?php endif; ?>
    <header class="bg-white shadow py-8 mb-8">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl text-gray-900 mb-2 font-bold">จัดการผู้ใช้งาน</h1>
            <p class="text-lg text-gray-600">จัดการระบบและดูรายชื่อผู้ใช้ทั้งหมด</p>
        </div>
    </header>
    <div class="container mx-auto px-4 flex-1 flex flex-col items-center">
        <div class="w-full max-w-3xl bg-white rounded-2xl shadow-xl p-8 border border-gray-200">
            <h2 class="text-2xl mb-4 text-black-600 text-center font-semibold">รายชื่อผู้ใช้</h2>
                        <!-- ฟอร์มเพิ่มผู้ใช้ใหม่ -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">เพิ่มผู้ใช้ใหม่</h3>
                            <?php if ($add_user_msg) echo $add_user_msg; ?>
                            <button type="button" onclick="document.getElementById('addUserForm').classList.toggle('hidden')" class="flex items-center gap-2 px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-400 hover:from-blue-600 hover:to-blue-500 text-white rounded-xl shadow-lg font-semibold mb-4 transition-all duration-200 text-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                เพิ่มผู้ใช้ใหม่
                            </button>
                            <form id="addUserForm" method="post" class="flex flex-col md:flex-row md:items-end gap-4 bg-gray-100 rounded-lg p-4 shadow border border-gray-200 hidden">
                                <div class="flex-1 min-w-[180px]">
                                    <label class="block text-gray-700 font-semibold mb-1 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15.75c2.364 0 4.582.574 6.879 1.654M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                                        ชื่อผู้ใช้
                                    </label>
                                    <input type="text" name="new_username" class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-gray-300 focus:ring-2 focus:ring-blue-500" required minlength="3" placeholder="กรอกชื่อผู้ใช้">
                                </div>
                                <div class="flex-1 min-w-[180px]">
                                    <label class="block text-gray-700 font-semibold mb-1 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12A4 4 0 118 12a4 4 0 018 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v2m0 4h.01" /></svg>
                                        รหัสผ่าน
                                    </label>
                                    <input type="password" name="new_password" class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-gray-300 focus:ring-2 focus:ring-green-500" required minlength="4" placeholder="กรอกรหัสผ่าน">
                                </div>
                                <div class="flex-1 min-w-[140px]">
                                    <label class="block text-gray-700 font-semibold mb-1 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" /></svg>
                                        สิทธิ์
                                    </label>
                                    <select name="new_role" class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-gray-300 focus:ring-2 focus:ring-yellow-500">
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                                <button type="submit" name="add_user" class="flex items-center gap-2 px-8 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold text-lg transition-all duration-200 mt-6 md:mt-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    บันทึก
                                </button>
                            </form>
                        </div>
            <?php // ...existing code... ?>
            <div class="overflow-x-auto w-full">
                <table class="min-w-full bg-white rounded-2xl shadow-xl border border-gray-200">
                    <thead class="bg-gray-100 border-b-2 border-gray-200">
                        <tr>
                            <th class="py-3 px-2 border-b font-bold text-black w-16 text-center">รหัส</th>
                            <th class="py-3 px-4 border-b font-bold text-black text-left">ชื่อผู้ใช้</th>
                            <th class="py-3 px-4 border-b font-bold text-black text-left">สิทธิ์</th>
                            <th class="py-3 px-4 border-b font-bold text-black text-left">สถานะออนไลน์</th>
                            <th class="py-3 px-4 border-b font-bold text-black text-left">สถานะบล็อก</th>
                            <th class="py-3 px-4 border-b font-bold text-black text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
                    $users = $db->query('SELECT id, username, role, is_online, is_blocked FROM users')->fetchAll(PDO::FETCH_ASSOC);
                    $rowAlt = false;
                    foreach ($users as $user) {
                        $rowAlt = !$rowAlt;
                        $rowClass = $rowAlt ? 'bg-white' : 'bg-gray-50';
                        echo '<tr class="' . $rowClass . ' hover:bg-blue-100 transition">';
                        // แสดงรหัส (id) เป็นข้อความธรรมดา ไม่สามารถแก้ไขได้
                        echo '<td class="py-2 px-2 border-b font-bold text-black text-center text-base rounded-l-lg">' . $user['id'] . '</td>';
                        echo '<td class="py-2 px-4 border-b text-black text-base">' . htmlspecialchars($user['username']) . '</td>';
                        echo '<td class="py-2 px-4 border-b text-black text-base">' . htmlspecialchars($user['role']) . '</td>';
                        echo '<td class="py-2 px-4 border-b text-base">' . ($user['is_online'] ? '<span class="text-green-600 font-semibold">ออนไลน์</span>' : '<span class="text-gray-400">ออฟไลน์</span>') . '</td>';
                        echo '<td class="py-2 px-4 border-b text-base">' . ($user['is_blocked'] ? '<span class="text-red-500 font-semibold">บล็อก</span>' : '<span class="text-green-600 font-semibold">ปกติ</span>') . '</td>';
                        echo '<td class="py-2 px-4 border-b rounded-r-lg text-center">';
                        if ($user['role'] !== 'admin') {
                            // ปุ่มลบ
                            echo '<form method="post" style="display:inline-block; margin-right:4px;">';
                            echo '<input type="hidden" name="user_id" value="' . $user['id'] . '">';
                            echo '<button type="submit" name="action" value="delete" class="inline-flex items-center justify-center bg-red-500 hover:bg-red-600 text-white w-9 h-9 rounded-full shadow transition-all duration-150 mr-1" title="ลบ">';
                            echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>';
                            echo '</button>';
                            echo '</form>';
                            // ปุ่มบล็อก/ปลดบล็อก
                            if ($user['is_blocked']) {
                                echo '<form method="post" style="display:inline-block;">';
                                echo '<input type="hidden" name="user_id" value="' . $user['id'] . '">';
                                echo '<button type="submit" name="action" value="unblock" class="inline-flex items-center justify-center bg-green-500 hover:bg-green-600 text-white w-9 h-9 rounded-full shadow transition-all duration-150 mr-1" title="ปลดบล็อก">';
                                echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                                echo '</button>';
                                echo '</form>';
                            } else {
                                echo '<form method="post" style="display:inline-block;">';
                                echo '<input type="hidden" name="user_id" value="' . $user['id'] . '">';
                                echo '<button type="submit" name="action" value="block" class="inline-flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white w-9 h-9 rounded-full shadow transition-all duration-150" title="บล็อก">';
                                echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-1.414 1.414M6.343 17.657l-1.414 1.414M12 8v4m0 4h.01" /></svg>';
                                echo '</button>';
                                echo '</form>';
                            }
                            // ปุ่มเปลี่ยนรหัสผ่าน (แสดงฟอร์มเมื่อคลิก)
                            echo '<button type="button" onclick="document.getElementById(\'pwresetform_' . $user['id'] . '\').classList.remove(\'hidden\');this.classList.add(\'hidden\');" class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white w-9 h-9 rounded-full shadow transition-all duration-150 ml-1" title="เปลี่ยนรหัสผ่าน">';
                            // Modern key/lock icon
                            echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="15" r="4"/><path d="M12 11V7a4 4 0 1 1 8 0v4"/></svg>';
                            echo '</button>';
                            echo '<form method="post" id="pwresetform_' . $user['id'] . '" class="hidden inline-flex items-center gap-1 ml-1" style="vertical-align:middle;">';
                            echo '<input type="hidden" name="user_id" value="' . $user['id'] . '">';
                            echo '<div class="relative">';
                            echo '<input type="password" name="new_password" placeholder="รหัสผ่านใหม่" minlength="4" class="px-2 py-1 border border-blue-300 rounded text-sm focus:ring-2 focus:ring-blue-400 transition w-[110px] pr-8" required autocomplete="new-password" id="pwreset_' . $user['id'] . '">';
                            // Show/hide password icon (eye)
                            echo '<button type="button" tabindex="-1" onclick="const f=document.getElementById(\'pwreset_' . $user['id'] . '\');f.type=f.type===\'password\'?\'text\':\'password\';this.blur();" class="absolute right-1 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 focus:outline-none" title="แสดง/ซ่อนรหัสผ่าน">';
                            echo '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
                            echo '</button>';
                            echo '</div>';
                            // Submit (check) icon
                            echo '<button type="submit" name="action" value="resetpw" class="inline-flex items-center justify-center bg-green-500 hover:bg-green-600 text-white w-9 h-9 rounded-full shadow transition-all duration-150 ml-1" title="รีเซ็ตรหัสผ่าน">';
                            echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="20 6 9.5 17 4 11.5"/></svg>';
                            echo '</button>';
                            // Cancel (X) icon
                            echo '<button type="button" onclick="document.getElementById(\'pwresetform_' . $user['id'] . '\').classList.add(\'hidden\');document.querySelector(\'#pwresetform_' . $user['id'] . '\').previousElementSibling.classList.remove(\'hidden\');return false;" class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-600 w-9 h-9 rounded-full shadow transition-all duration-150 ml-1" title="ยกเลิก">';
                            echo '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
                            echo '</button>';
                            echo '</form>';
                        } else {
                            echo '<span class="text-gray-400">-</span>';
                        }
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer class="bg-gray-100 text-gray-500 text-center py-4 mt-auto border-t border-gray-200">
        <div class="container mx-auto px-4">
            &copy; 2025 ระบบจองห้องประชุมออนไลน์
        </div>
    </footer>
</body>
</html>
