<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
require_once 'db.php';

// ห้องประชุมที่รองรับ
$rooms = [
    'ห้องประชุมห้วยทราย 1',
    'ห้องประชุมห้วยทราย 2',
    'ห้องประชุมห้วยทราย 3'
];

// ตรวจสอบและสร้างตาราง room_images ถ้ายังไม่มี
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS room_images (
        room VARCHAR(100) PRIMARY KEY,
        image_path VARCHAR(255) DEFAULT NULL
    )");
    // เพิ่ม row สำหรับแต่ละห้องถ้ายังไม่มี
    foreach ($rooms as $room) {
        $stmt = $pdo->prepare('INSERT IGNORE INTO room_images (room) VALUES (?)');
        $stmt->execute([$room]);
    }
} catch (Exception $e) {}

// อัปโหลดรูป
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room']) && isset($_FILES['image'])) {
    $room = $_POST['room'];
    if (in_array($room, $rooms)) {
        $file = $_FILES['image'];
        // รองรับ blob จาก Cropper.js (image/png)
        $allowed_types = ['image/png','image/jpeg','image/jpg','image/gif'];
        if (in_array($file['type'], $allowed_types) && $file['size'] < 5*1024*1024) {
            // กำหนดนามสกุลไฟล์จาก mime type
            $ext = ($file['type'] === 'image/png') ? 'png' : (($file['type'] === 'image/jpeg' || $file['type'] === 'image/jpg') ? 'jpg' : 'gif');
            $target = 'uploads/room_' . md5($room) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $stmt = $pdo->prepare('UPDATE room_images SET image_path = ? WHERE room = ?');
                $stmt->execute([$target, $room]);
                $success = 'อัปโหลดรูปสำเร็จ';
            } else {
                $error = 'อัปโหลดไฟล์ไม่สำเร็จ';
            }
        } else {
            $error = 'ไฟล์ต้องเป็น png, jpg, jpeg หรือ gif และขนาดไม่เกิน 5MB';
        }
    }
}
// ดึงรูปปัจจุบัน
$room_images = [];
$stmt = $pdo->query('SELECT * FROM room_images');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $room_images[$row['room']] = $row['image_path'];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เปลี่ยนรูปห้องประชุม | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900">
    <?php include 'navbar.php'; ?>
    <main class="container mx-auto px-4 py-10 max-w-5xl">
        <header class="bg-white shadow py-8 mb-8 rounded-xl">
            <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-2 text-center">เปลี่ยนรูปห้องประชุม <span class="text-blue-700">(Admin)</span></h1>
            <p class="text-lg text-gray-600 text-center">เลือกรูปใหม่สำหรับแต่ละห้องประชุม <span class="text-xs block">(รองรับไฟล์ jpg, jpeg, png, gif ขนาดไม่เกิน 5MB)</span></p>
        </header>
        <?php if ($success): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-6 border border-green-300 text-center animate-fade-in-down shadow">🎉 <?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-6 border border-red-300 text-center animate-fade-in-down shadow">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 justify-items-center">
            <?php foreach ($rooms as $room): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xs flex flex-col border border-gray-200">
                    <form method="post" enctype="multipart/form-data" class="flex flex-col gap-2 flex-1 w-full" ondragover="event.preventDefault();this.classList.add('ring-2','ring-blue-400')" ondragleave="this.classList.remove('ring-2','ring-blue-400')" ondrop="event.preventDefault();this.classList.remove('ring-2','ring-blue-400');this.querySelector('input[type=file]').files = event.dataTransfer.files">
                        <input type="hidden" name="room" value="<?php echo htmlspecialchars($room); ?>">
                        <label class="font-bold mb-1 text-gray-800 text-lg flex items-center gap-2 justify-center">
                            <svg xmlns='http://www.w3.org/2000/svg' class='w-5 h-5 text-blue-500' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9.75 17L4.75 12l5-5M14.25 7l5 5-5 5'/></svg>
                            <?php echo $room; ?>
                        </label>
                        <div class="h-40 w-full flex items-center justify-center bg-white rounded-xl overflow-hidden border-2 border-blue-200 shadow relative cursor-pointer mb-2 image-upload-area" onclick="this.parentNode.querySelector('input[type=file]').click();">
                            <?php if (!empty($room_images[$room]) && file_exists($room_images[$room])): ?>
                                <img src="<?php echo $room_images[$room] . '?v=' . filemtime($room_images[$room]); ?>" alt="<?php echo $room; ?>" class="object-cover w-full h-full transition-transform duration-200 hover:scale-110 preview-<?php echo md5($room); ?> rounded-xl">
                                <div class="absolute inset-0 bg-black bg-opacity-30 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-200 rounded-xl">
                                    <span class="text-white font-semibold text-base"><svg xmlns='http://www.w3.org/2000/svg' class='w-6 h-6 inline-block mr-1' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5 5 5M12 15V3'/></svg>เปลี่ยนรูป</span>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-300 text-lg flex flex-col items-center"><svg xmlns='http://www.w3.org/2000/svg' class='w-8 h-8 mb-1' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 4v16m8-8H4'/></svg>ไม่มีรูป</span>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="image" accept="image/*" required class="hidden" onchange="const preview=this.parentNode.querySelector('.preview-<?php echo md5($room); ?>');if(this.files[0]){preview.src=window.URL.createObjectURL(this.files[0]);preview.classList.remove('hidden');}">
                        <button type="submit" class="mt-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded text-center transition w-full">อัปโหลดรูปใหม่</button>
                        <div class="mt-1 text-xs text-gray-400 flex items-center gap-1 justify-center"><svg xmlns='http://www.w3.org/2000/svg' class='w-3 h-3' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'/></svg>ขนาดไม่เกิน 5MB</div>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        <style>
        @keyframes fade-in-down {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { animation: fade-in-down 0.5s cubic-bezier(.4,0,.2,1); }
        .image-upload-area {
            transition: box-shadow 0.2s, border-color 0.2s;
        }
        .image-upload-area.active {
            box-shadow: 0 0 0 4px #3b82f6;
            border-color: #2563eb;
        }
        </style>
        <script>
        // แสดง preview ทันทีเมื่อเลือกไฟล์ และเพิ่ม border
        document.querySelectorAll('input[type=file][name=image]').forEach(function(input) {
            input.addEventListener('change', function() {
                const preview = input.parentNode.querySelector('.preview-' + '<?php echo md5($room); ?>');
                const area = input.parentNode.querySelector('.image-upload-area');
                if (input.files && input.files[0]) {
                    preview.src = URL.createObjectURL(input.files[0]);
                    preview.classList.remove('hidden');
                    if (area) area.classList.add('active');
                } else {
                    if (area) area.classList.remove('active');
                }
            });
            // Remove border if file input is cleared
            input.addEventListener('click', function() {
                const area = input.parentNode.querySelector('.image-upload-area');
                if (area) area.classList.remove('active');
            });
        });
        // Add border on dragover
        document.querySelectorAll('.image-upload-area').forEach(function(area) {
            area.addEventListener('dragover', function() {
                area.classList.add('active');
            });
            area.addEventListener('dragleave', function() {
                area.classList.remove('active');
            });
            area.addEventListener('drop', function() {
                area.classList.add('active');
            });
        });
        </script>
    </main>
</body>
</html>
