<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
require_once 'db.php';

$user = $_SESSION['user'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// ดึงข้อมูลผู้ใช้
try {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$user]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $profile = null;
}

// อัปเดตข้อมูลโปรไฟล์
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $profile) {
    $new_username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $change_password = !empty($_POST['current_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password']);
    // ตรวจสอบอีเมล
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) && $email !== '') {
        $error = 'รูปแบบอีเมลไม่ถูกต้อง';
    } elseif ($new_username === '') {
        $error = 'กรุณากรอกชื่อผู้ใช้';
    } elseif ($change_password && $_POST['new_password'] !== $_POST['confirm_password']) {
        $error = 'รหัสผ่านใหม่กับยืนยันรหัสผ่านไม่ตรงกัน';
    } else {
        try {
            // ตรวจสอบชื่อผู้ใช้ซ้ำ (ถ้าเปลี่ยน)
            if ($new_username !== $profile['username']) {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
                $stmt->execute([$new_username]);
                if ($stmt->fetchColumn() > 0) {
                    $error = 'ชื่อผู้ใช้นี้ถูกใช้แล้ว';
                }
            }
            if (!$error) {
                // อัปเดตอีเมลและชื่อผู้ใช้
                $stmt = $pdo->prepare('UPDATE users SET username = ?, email = ? WHERE username = ?');
                $stmt->execute([$new_username, $email, $user]);
                $_SESSION['user'] = $new_username;
                $profile['username'] = $new_username;
                $profile['email'] = $email;
                $user = $new_username;
                // เปลี่ยนรหัสผ่านถ้ากรอก
                if ($change_password) {
                    if (password_verify($_POST['current_password'], $profile['password'])) {
                        $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE username = ?');
                        $stmt->execute([$hashed, $user]);
                        $success = 'เปลี่ยนรหัสผ่านสำเร็จ';
                    } else {
                        $error = 'รหัสผ่านปัจจุบันไม่ถูกต้อง';
                    }
                }
                if (!$error) {
                    header('Location: profile.php');
                    exit();
                }
            }
        } catch (Exception $e) {
            $error = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขโปรไฟล์ | ระบบจองห้องประชุมออนไลน์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900">
    <?php include 'navbar.php'; ?>
    <header class="bg-white shadow py-8 mb-8">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">เปลี่ยนรูปโปรไฟล์และแก้ไข</h1>
            <p class="text-lg text-gray-500">คุณสามารถเปลี่ยนรูปโปรไฟล์และแก้ไขข้อมูลส่วนตัวได้ที่นี่</p>
        </div>
    </header>
    <main class="container mx-auto max-w-xl px-4 py-6 bg-white rounded-xl shadow-xl text-gray-900">
        <div class="flex flex-col items-center">
            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-blue-600 to-blue-300 flex items-center justify-center mb-4 shadow-lg overflow-hidden">
                <?php
                $avatar = (!empty($profile['avatar']) && file_exists($profile['avatar'])) ? $profile['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($profile['username']) . '&background=3b82f6&color=fff&size=128';
                ?>
                <img src="<?php echo $avatar; ?>" alt="avatar" class="object-cover w-full h-full">
            </div>
            <?php if ($profile): ?>
            <form method="post" action="upload_avatar.php" enctype="multipart/form-data" class="mb-4 flex flex-col items-center gap-2" id="avatarFormEdit">
                <input type="file" name="avatar" accept="image/*" class="hidden" id="avatarInputEdit">
                <button type="button" onclick="document.getElementById('avatarInputEdit').click()"
                    class="flex items-center gap-2 px-5 py-2 bg-gradient-to-r from-blue-500 to-blue-400 hover:from-blue-600 hover:to-blue-500 text-white rounded-full shadow-lg text-base font-semibold transition-all duration-200 ring-1 ring-blue-300 hover:ring-2 hover:scale-105">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h6" /></svg>
                    เปลี่ยนรูปโปรไฟล์
                </button>
            </form>
            <!-- Modal สำหรับ crop รูป -->
            <div id="cropModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-lg p-4 shadow-lg flex flex-col items-center">
                    <div class="mb-2 font-bold">ปรับขนาด/ตัดขอบรูปโปรไฟล์</div>
                    <div><img id="cropImage" style="max-width:300px;max-height:300px;"></div>
                    <div class="flex gap-2 mt-4">
                        <button id="cropCancel" class="px-4 py-1 bg-gray-300 hover:bg-gray-400 rounded">ยกเลิก</button>
                        <button id="cropSave" class="px-4 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded">บันทึก</button>
                    </div>
                </div>
            </div>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet" />
            <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
            <script>
            let cropper, fileInput = document.getElementById('avatarInputEdit');
            fileInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(ev) {
                        document.getElementById('cropImage').src = ev.target.result;
                        document.getElementById('cropModal').classList.remove('hidden');
                        if (cropper) cropper.destroy();
                        cropper = new Cropper(document.getElementById('cropImage'), {
                            aspectRatio: 1,
                            viewMode: 1,
                            minContainerWidth: 300,
                            minContainerHeight: 300
                        });
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
            document.getElementById('cropCancel').onclick = function() {
                document.getElementById('cropModal').classList.add('hidden');
                if (cropper) cropper.destroy();
                fileInput.value = '';
            };
            document.getElementById('cropSave').onclick = function() {
                let canvas = cropper.getCroppedCanvas({width:300,height:300});
                canvas.toBlob(function(blob) {
                    let formData = new FormData();
                    formData.append('avatar', blob, 'avatar.png');
                    fetch('upload_avatar.php', {
                        method: 'POST',
                        body: formData
                    }).then(() => window.location.reload());
                }, 'image/png');
                document.getElementById('cropModal').classList.add('hidden');
                if (cropper) cropper.destroy();
            };
            </script>
            <?php endif; ?>
            <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 flex flex-col gap-6 border border-gray-200">
                <?php if ($success): ?>
                    <div class="bg-green-50 text-green-700 p-3 rounded text-center flex items-center gap-2 justify-center border border-green-200">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        <?php echo $success; ?>
                    </div>
                <?php elseif ($error): ?>
                    <div class="bg-red-50 text-red-700 p-3 rounded text-center flex items-center gap-2 justify-center border border-red-200">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <?php if ($profile): ?>
                <form method="post" class="space-y-6">
                    <div>
                        <label class="block font-semibold mb-1 text-gray-700 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15.75c2.364 0 4.582.574 6.879 1.654M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                            ชื่อผู้ใช้
                        </label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($profile['username']); ?>" class="w-full px-4 py-2 rounded bg-gray-50 text-gray-900 border border-gray-200 focus:ring-2 focus:ring-blue-400" required>
                    </div>
                    <div>
                        <label for="email" class="block font-semibold mb-1 text-gray-700 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12A4 4 0 118 12a4 4 0 018 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v2m0 4h.01" /></svg>
                            อีเมล
                        </label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>" class="w-full px-4 py-2 rounded bg-gray-50 text-gray-900 border border-gray-200 focus:ring-2 focus:ring-blue-400" placeholder="กรอกอีเมล">
                    </div>
                    <div class="border-t border-gray-200 pt-4">
                        <div class="font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" /></svg>
                            เปลี่ยนรหัสผ่าน
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <input type="password" name="current_password" class="col-span-1 md:col-span-1 px-3 py-2 rounded bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-blue-400" placeholder="รหัสผ่านปัจจุบัน">
                            <input type="password" name="new_password" class="col-span-1 md:col-span-1 px-3 py-2 rounded bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-blue-400" placeholder="รหัสผ่านใหม่">
                            <input type="password" name="confirm_password" class="col-span-1 md:col-span-1 px-3 py-2 rounded bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-blue-400" placeholder="ยืนยันรหัสผ่านใหม่">
                        </div>
                        <div class="text-xs text-gray-400 mt-1">* หากไม่ต้องการเปลี่ยนรหัสผ่าน ให้เว้นว่าง</div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow font-semibold transition flex items-center gap-2">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            บันทึก
                        </button>
                    </div>
                </form>
                <?php else: ?>
                    <div class="text-red-500 text-center">ไม่พบข้อมูลผู้ใช้</div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
