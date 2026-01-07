<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
require_once 'db.php'; // ถ้ามีไฟล์ db.php สำหรับเชื่อมต่อฐานข้อมูล

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล (ใช้ username จาก session)
$user = $_SESSION['user'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
try {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$user]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $profile = null;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ | ระบบจองห้องประชุมออนไลน์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900">
    <?php include 'navbar.php'; ?>
    <header class="bg-white shadow py-8 mb-8">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">โปรไฟล์ผู้ใช้งาน</h1>
            <p class="text-lg text-gray-500">ดูข้อมูลบัญชีและสถานะของคุณ</p>
        </div>
    </header>
    <main class="container mx-auto max-w-xl px-4 py-6 bg-white rounded-xl shadow-xl text-gray-900">
    <?php if ($profile): ?>
        <div class="mb-6 flex flex-col items-center">
            <form method="post" action="upload_avatar.php" enctype="multipart/form-data" class="mb-4 flex flex-col items-center gap-2 relative group" id="avatarForm">
                <input type="file" name="avatar" accept="image/*" class="hidden" id="avatarInput">
                <?php
                $avatar = (!empty($profile['avatar']) && file_exists($profile['avatar'])) ? $profile['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($profile['username']) . '&background=3b82f6&color=fff&size=128';
                // กรอบรูป 5 แบบ (CSS class)
                $frameStyles = [
                    'border-4 border-blue-500 shadow-lg',
                    'border-4 border-pink-400 shadow-xl',
                    'border-4 border-yellow-400 shadow-lg ring-4 ring-yellow-200',
                    'border-4 border-green-500 shadow-2xl',
                    'border-4 border-purple-500 shadow-lg ring-2 ring-purple-300',
                ];
                $selectedFrame = isset($profile['avatar_frame']) ? intval($profile['avatar_frame']) : 0;
                ?>
                <div class="w-28 h-28 rounded-full flex items-center justify-center mb-4 overflow-hidden cursor-pointer relative group <?php echo $frameStyles[$selectedFrame]; ?>" id="avatarClickable">
                    <img src="<?php echo $avatar; ?>" alt="avatar" class="object-cover w-full h-full">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 flex items-center justify-center transition duration-200">
                        <span id="avatarChangeText" class="opacity-0 group-hover:opacity-100 text-white text-sm font-semibold flex flex-col items-center transition duration-200">
                            <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h6" /></svg>
                            เปลี่ยนรูปโปรไฟล์
                        </span>
                    </div>
                </div>
                <!-- เลือกกรอบรูป -->
                <div class="flex gap-2 mt-2">
                <?php foreach ($frameStyles as $i => $style): ?>
                    <label class="cursor-pointer">
                        <input type="radio" name="avatar_frame" value="<?php echo $i; ?>" <?php if ($selectedFrame === $i) echo 'checked'; ?> class="hidden frame-radio">
                        <div class="w-12 h-12 rounded-full overflow-hidden flex items-center justify-center <?php echo $style; ?> border-4 border-opacity-80 transition-all duration-150 <?php if ($selectedFrame === $i) echo 'ring-4 ring-blue-400 scale-110'; ?>">
                            <img src="<?php echo $avatar; ?>" alt="frame-preview" class="object-cover w-full h-full">
                        </div>
                    </label>
                <?php endforeach; ?>
                </div>
            </form>
            <!-- Modal สำหรับ crop รูป -->
            <div id="cropModalProfile" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-lg p-4 shadow-lg flex flex-col items-center">
                    <div class="mb-2 font-bold">ปรับขนาด/ตัดขอบรูปโปรไฟล์</div>
                    <div><img id="cropImageProfile" style="max-width:300px;max-height:300px;"></div>
                    <div class="flex gap-2 mt-4">
                        <button id="cropCancelProfile" class="px-4 py-1 bg-gray-300 hover:bg-gray-400 rounded">ยกเลิก</button>
                        <button id="cropSaveProfile" class="px-4 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded">บันทึก</button>
                    </div>
                </div>
            </div>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet" />
            <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
            <script>
            let cropperProfile, fileInputProfile = document.getElementById('avatarInput');
            // Click avatar triggers file input
            document.getElementById('avatarClickable').onclick = function() {
                // ถ้ากำลังเลือกกรอบ ไม่ต้อง trigger file input
                let box = document.getElementById('frameSelectBox');
                if (box && !box.classList.contains('hidden')) return;
                fileInputProfile.click();
            };
            // ปุ่มเปลี่ยนกรอบ (ถ้ามี)
            var changeFrameBtn = document.getElementById('changeFrameBtn');
            if (changeFrameBtn) {
                changeFrameBtn.onclick = function() {
                    let box = document.getElementById('frameSelectBox');
                    let avatarText = document.getElementById('avatarChangeText');
                    box.classList.toggle('hidden');
                    // ซ่อนข้อความเปลี่ยนรูปโปรไฟล์ขณะเลือกกรอบ
                    if (!box.classList.contains('hidden')) {
                        avatarText.style.display = 'none';
                    } else {
                        avatarText.style.display = '';
                    }
                };
            }
            // กรอบรูป preview radio
            document.querySelectorAll('.frame-radio').forEach(function(radio, idx) {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.frame-radio').forEach(function(r, i) {
                        let frameDiv = r.parentElement.querySelector('div');
                        if (r.checked) {
                            frameDiv.classList.add('ring-4', 'ring-blue-400', 'scale-110');
                        } else {
                            frameDiv.classList.remove('ring-4', 'ring-blue-400', 'scale-110');
                        }
                    });
                    // เปลี่ยนกรอบใหญ่ทันที
                    let mainAvatar = document.getElementById('avatarClickable');
                    let frameStyles = [
                        'border-4 border-blue-500 shadow-lg',
                        'border-4 border-pink-400 shadow-xl',
                        'border-4 border-yellow-400 shadow-lg ring-4 ring-yellow-200',
                        'border-4 border-green-500 shadow-2xl',
                        'border-4 border-purple-500 shadow-lg ring-2 ring-purple-300',
                    ];
                    mainAvatar.className = 'w-28 h-28 rounded-full flex items-center justify-center mb-4 overflow-hidden cursor-pointer relative group ' + frameStyles[idx];
                });
            });
            fileInputProfile.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(ev) {
                        document.getElementById('cropImageProfile').src = ev.target.result;
                        document.getElementById('cropModalProfile').classList.remove('hidden');
                        if (cropperProfile) cropperProfile.destroy();
                        cropperProfile = new Cropper(document.getElementById('cropImageProfile'), {
                            aspectRatio: 1,
                            viewMode: 1,
                            minContainerWidth: 300,
                            minContainerHeight: 300
                        });
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
            document.getElementById('cropCancelProfile').onclick = function() {
                document.getElementById('cropModalProfile').classList.add('hidden');
                if (cropperProfile) cropperProfile.destroy();
                fileInputProfile.value = '';
            };
            document.getElementById('cropSaveProfile').onclick = function() {
                let canvas = cropperProfile.getCroppedCanvas({width:300,height:300});
                canvas.toBlob(function(blob) {
                    let formData = new FormData();
                    formData.append('avatar', blob, 'avatar.png');
                    // ส่งค่า frame ที่เลือกไปด้วย
                    let frame = document.querySelector('.frame-radio:checked').value;
                    formData.append('avatar_frame', frame);
                    fetch('upload_avatar.php', {
                        method: 'POST',
                        body: formData
                    }).then(() => {
                        // set flag แจ้งเตือนใน localStorage
                        localStorage.setItem('profile_avatar_success', '1');
                        window.location.reload();
                    });
                }, 'image/png');
                document.getElementById('cropModalProfile').classList.add('hidden');
                if (cropperProfile) cropperProfile.destroy();
            };
            // Toast แจ้งเตือนหลังเปลี่ยนรูปโปรไฟล์ (เหมือน index.php)
            window.addEventListener('DOMContentLoaded', function() {
                if (localStorage.getItem('profile_avatar_success')) {
                    let toast = document.createElement('div');
                    toast.id = 'toast-success';
                    toast.className = 'fixed top-20 right-6 z-50 flex items-center w-auto max-w-xs p-4 border border-green-300 bg-white text-green-800 rounded-xl shadow-2xl animate-fade-in-out';
                    toast.style.fontFamily = "'Noto Sans Thai', sans-serif";
                    toast.innerHTML = `<svg class="w-7 h-7 mr-3 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2.5" fill="#d1fae5"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 12.5l2.5 2.5 5-5" stroke="#10b981" stroke-width="2.5"/></svg><span class="font-semibold text-base">เปลี่ยนรูปโปรไฟล์สำเร็จ!</span>`;
                    document.body.appendChild(toast);
                    setTimeout(function() {
                        toast.style.display = 'none';
                        localStorage.removeItem('profile_avatar_success');
                    }, 2500);
                }
            });
            </script>
            <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6 flex flex-col gap-4 border border-gray-200">
                <div class="flex items-center gap-3">
                    <span class="font-semibold w-32 text-gray-700 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15.75c2.364 0 4.582.574 6.879 1.654M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                        ชื่อผู้ใช้:
                    </span>
                    <span class="text-lg text-gray-900 font-bold tracking-wide"><?php echo htmlspecialchars($profile['username']); ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-semibold w-32 text-gray-700 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12A4 4 0 118 12a4 4 0 018 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v2m0 4h.01" /></svg>
                        อีเมล:
                    </span>
                    <span class="text-gray-900"><?php echo !empty($profile['email']) ? htmlspecialchars($profile['email']) : '<span class=\'text-gray-400\'>-</span>'; ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-semibold w-32 text-gray-700 flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" /></svg>
                        สถานะ:
                    </span>
                    <span class="text-blue-500 font-semibold"><?php echo $role === 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-semibold w-32 text-gray-700 flex items-center gap-2 shadow-sm bg-pink-50 rounded px-2 py-1">
                        <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        วันที่สมัคร:
                    </span>
                    <span class="text-gray-900 shadow-sm bg-pink-50 rounded px-2 py-1">
                        <?php
                        if (!empty($profile['created_at'])) {
                            $date = date('Y-m-d', strtotime($profile['created_at']));
                            echo htmlspecialchars($date);
                        } else {
                            echo '<span class=\'text-gray-400\'>-</span>';
                        }
                        ?>
                    </span>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-red-500">ไม่พบข้อมูลผู้ใช้</div>
    <?php endif; ?>
    <div class="flex justify-center">
        <?php if ($profile): ?>
            <a href="edit_profile.php"
               class="inline-flex items-center gap-2 mt-6 px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-400 hover:from-blue-600 hover:to-blue-500 text-white rounded-full shadow-lg text-base font-semibold transition-all duration-200 ring-1 ring-blue-300 hover:ring-2 hover:scale-105">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h6" /></svg>
                แก้ไขโปรไฟล์
            </a>
        <?php endif; ?>
    </div>
    </main>
</body>
</html>
