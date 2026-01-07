<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เกี่ยวกับเว็บไซต์ | ระบบจองห้องประชุมออนไลน์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-black">
<?php include 'navbar.php'; ?>
    <main class="container mx-auto px-4 py-10 flex-1 flex items-center justify-center">
        <div class="w-full max-w-5xl mx-auto bg-white rounded-2xl shadow-2xl p-6 md:p-12 border border-blue-100">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-black text-center tracking-wide">เกี่ยวกับเว็บไซต์</h1>
            <p class="mb-6 text-lg text-black text-center font-medium">เว็บไซต์นี้เป็นระบบจองห้องประชุมออนไลน์ <span class="text-black">พัฒนาเพื่อความสะดวก</span> ในการจองห้องประชุมผ่านอินเทอร์เน็ต<br>รองรับทั้ง <span class="text-black">ผู้ใช้ทั่วไป</span> และ <span class="text-black">ผู้ดูแลระบบ (Admin)</span></p>
            <div class="flex flex-col md:flex-row md:items-stretch md:justify-between gap-10 mt-8">
                                <!-- Profile Cards (Grid) -->
                                <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-14 px-0 md:px-4">
                                    <!-- Card 1 -->
                                    <div class="flex flex-col items-center bg-gradient-to-br from-blue-50 via-white to-blue-100 rounded-2xl p-8 md:p-10 shadow-xl border border-blue-200">

                                        <h2 class="text-2xl font-bold text-blue-900 mb-1">นายอภิสร วงศ์สีดา</h2>
                                        <div class="text-gray-700 mb-2">ปวช. 3/1 คอมพิวเตอร์ธุรกิจ</div>
                                        <ul class="list-none space-y-1 text-gray-800 text-base mb-2">
                                            <li><span class="font-semibold text-blue-900">อีเมล:</span> <a href="mailto:oif3736@gamil.com" class="underline hover:text-blue-700 transition">oif3736@gamil.com</a></li>
                                            <li><span class="font-semibold text-blue-900">เฟสบุ๊ค:</span> <a href="https://facebook.com/profile.php?id=100010123456789" target="_blank" class="underline hover:text-blue-700 transition">Kob Aphisorn Wongseeda</a></li>
                                        </ul>
                                        <div class="flex gap-4 text-gray-600 text-sm">
                                            <span><span class="font-semibold text-blue-900">อายุ:</span> 17 ปี</span>
                                            <span><span class="font-semibold text-blue-900">ปีที่พัฒนา:</span> 2025</span>
                                        </div>
                                    </div>
                                    <!-- Card 2 -->
                                    <div class="flex flex-col items-center bg-gradient-to-br from-blue-50 via-white to-blue-100 rounded-2xl p-8 md:p-10 shadow-xl border border-blue-200">

                                        <h2 class="text-2xl font-bold text-blue-900 mb-1">นายสิรภัทร ไทพิชิต</h2>
                                        <div class="text-gray-700 mb-2">ปวช. 3/1 คอมพิวเตอร์ธุรกิจ</div>
                                        <ul class="list-none space-y-1 text-gray-800 text-base mb-2">
                                            <li><span class="font-semibold text-blue-900">อีเมล:</span> <a href="mailto:example@email.com" class="underline hover:text-blue-700 transition">example@email.com</a></li>
                                            <li><span class="font-semibold text-blue-900">เฟสบุ๊ค:</span> <a href="#" target="_blank" class="underline hover:text-blue-700 transition">Siraphat Thaiphichit</a></li>
                                        </ul>
                                        <div class="flex gap-4 text-gray-600 text-sm">
                                            <span><span class="font-semibold text-blue-900">อายุ:</span> 17 ปี</span>
                                            <span><span class="font-semibold text-blue-900">ปีที่พัฒนา:</span> 2025</span>
                                        </div>
                                    </div>
                                </div>
                <!-- Avatar & Upload (Admin only) -->
                <div class="flex-1 flex flex-col items-center justify-center">
                <?php if (isset($_SESSION['user']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <form id="avatarUploadForm" action="upload_avatar_admin.php" method="post" enctype="multipart/form-data" class="hidden">
                        <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none" onchange="document.getElementById('avatarUploadForm').submit();">
                    </form>
                    <div class="relative group cursor-pointer mb-4" style="width:170px;height:170px;" onclick="document.getElementById('avatarInput').click();">
                        <img src="uploads/avatar.jpg?v=<?=file_exists('uploads/avatar.jpg') ? filemtime('uploads/avatar.jpg') : time()?>" alt="Aphsiorn034" class="object-cover w-full h-full rounded-full border-4 border-blue-700 shadow-2xl transition-transform duration-200 group-hover:scale-105" onerror="this.src='https://ui-avatars.com/api/?name=Aphsiorn034&background=cccccc&color=222222&size=170'">
                        <div class="absolute inset-0 rounded-full bg-blue-900 bg-opacity-60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <span class="text-white font-bold text-lg tracking-wide">เปลี่ยนรูป</span>
                        </div>
                    </div>
                    <span class="text-blue-900 text-xl font-bold mt-2">เเก็งค์เเต่งไมโครเวฟ</span>
                    <span class="text-gray-700 text-base mt-1">Web Developer</span>
                    <?php if (isset($_GET['upload'])): ?>
                        <?php if ($_GET['upload'] === 'success'): ?>
                            <span class="text-green-600 font-medium mt-2">อัปโหลดสำเร็จ!</span>
                        <?php elseif ($_GET['upload'] === 'typeerror'): ?>
                            <span class="text-red-600 font-medium mt-2">ไฟล์ต้องเป็น JPG, PNG หรือ GIF</span>
                        <?php else: ?>
                            <span class="text-red-600 font-medium mt-2">เกิดข้อผิดพลาดในการอัปโหลด</span>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="mb-4" style="width:170px;height:170px;">
                        <img src="uploads/avatar.jpg?v=<?=file_exists('uploads/avatar.jpg') ? filemtime('uploads/avatar.jpg') : time()?>" alt="Aphsiorn034" class="object-cover w-full h-full rounded-full border-4 border-blue-700 shadow-2xl" onerror="this.src='https://ui-avatars.com/api/?name=Aphsiorn034&background=cccccc&color=222222&size=170'">
                    </div>
                    <span class="text-blue-900 text-xl font-bold mt-2">Aphsiorn034</span>
                    <span class="text-gray-700 text-base mt-1">Web Developer</span>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    <footer class="bg-gray-100 text-gray-500 text-center py-4 mt-auto border-t border-gray-200">
        <div class="container mx-auto px-4">
            &copy; 2025 ระบบจองห้องประชุมออนไลน์
        </div>
    </footer>
</body>
</html>
