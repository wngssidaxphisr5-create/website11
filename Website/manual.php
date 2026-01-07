<?php
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คู่มือการใช้งานเว็บไซต์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900" style="font-family: 'Noto Sans Thai', sans-serif;">
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <header class="relative bg-gradient-to-r from-blue-50 via-white to-pink-50 border-b-2 border-blue-100 shadow-xl py-12 mb-10 overflow-hidden">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold text-blue-700 mb-3 flex items-center justify-center gap-4 drop-shadow-lg">
                <i class="fa-solid fa-book-open animate-bounce text-4xl md:text-5xl text-pink-400"></i>
                <span class="bg-gradient-to-r from-blue-600 via-pink-500 to-yellow-400 bg-clip-text text-transparent">คู่มือการใช้งานเว็บไซต์จองห้องประชุม</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-600 mt-3 font-medium drop-shadow-sm">
                เรียนรู้วิธีใช้งานระบบจองห้องประชุมออนไลน์อย่างง่ายดาย
            </p>
        </div>
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-pink-100 rounded-full opacity-40 blur-2xl"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-100 rounded-full opacity-40 blur-2xl"></div>
    </header>

    <!-- Manual Content Section -->
    <section class="container mx-auto px-4 mb-10 flex-1">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 justify-items-center">
            <!-- Card 1: สมัครสมาชิก & เข้าสู่ระบบ -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xl flex flex-col border border-gray-200 p-7">
                <h2 class="text-xl font-bold text-blue-600 mb-4 flex items-center gap-2"><i class="fa-solid fa-user-plus"></i> 1. การสมัครสมาชิก</h2>
                <ol class="list-decimal ml-6 text-gray-700 space-y-2">
                    <li><i class="fa-solid fa-user-plus text-blue-400 mr-2"></i>คลิกที่ปุ่ม "สมัครสมาชิก" บนหน้าเข้าสู่ระบบ</li>
                    <li><i class="fa-solid fa-id-card text-pink-400 mr-2"></i>กรอกชื่อผู้ใช้ รหัสผ่าน และยืนยันรหัสผ่าน</li>
                    <li><i class="fa-solid fa-check-circle text-green-400 mr-2"></i>กดปุ่ม "สมัครสมาชิก" เพื่อสร้างบัญชี</li>
                </ol>
                <h2 class="text-xl font-bold text-blue-600 mt-8 mb-4 flex items-center gap-2"><i class="fa-solid fa-right-to-bracket"></i> 2. การเข้าสู่ระบบ</h2>
                <ol class="list-decimal ml-6 text-gray-700 space-y-2">
                    <li><i class="fa-solid fa-user text-blue-400 mr-2"></i>กรอกชื่อผู้ใช้และรหัสผ่านในหน้าเข้าสู่ระบบ</li>
                    <li><i class="fa-solid fa-right-to-bracket text-green-400 mr-2"></i>กดปุ่ม "เข้าสู่ระบบ" เพื่อเข้าสู่ระบบ</li>
                </ol>
            </div>
            <!-- Card 2: การจองห้อง & โปรไฟล์ & ติดต่อ -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xl flex flex-col border border-gray-200 p-7">
                <h2 class="text-xl font-bold text-blue-600 mb-4 flex items-center gap-2"><i class="fa-solid fa-calendar-check"></i> 3. การจองห้องประชุม</h2>
                <ol class="list-decimal ml-6 text-gray-700 space-y-2">
                    <li><i class="fa-solid fa-door-open text-blue-400 mr-2"></i>เลือกเมนู "สถานะห้องประชุม" เพื่อดูห้องว่าง</li>
                    <li><i class="fa-solid fa-clock text-pink-400 mr-2"></i>เลือกห้องและเวลาที่ต้องการจอง</li>
                    <li><i class="fa-solid fa-check-circle text-green-400 mr-2"></i>กรอกข้อมูลและยืนยันการจอง</li>
                </ol>
                <h2 class="text-xl font-bold text-blue-600 mt-8 mb-4 flex items-center gap-2"><i class="fa-solid fa-user-gear"></i> 4. การจัดการโปรไฟล์</h2>
                <ol class="list-decimal ml-6 text-gray-700 space-y-2">
                    <li><i class="fa-solid fa-user-circle text-blue-400 mr-2"></i>คลิกที่ชื่อผู้ใช้มุมขวาบน แล้วเลือก "โปรไฟล์"</li>
                    <li><i class="fa-solid fa-pen-to-square text-pink-400 mr-2"></i>สามารถแก้ไขข้อมูลส่วนตัวหรือเปลี่ยนรหัสผ่านได้</li>
                </ol>
                <h2 class="text-xl font-bold text-blue-600 mt-8 mb-4 flex items-center gap-2"><i class="fa-solid fa-headset"></i> 5. ติดต่อผู้ดูแลระบบ</h2>
                <ul class="list-disc ml-6 text-gray-700 space-y-2">
                    <li><i class="fa-solid fa-envelope text-blue-400 mr-2"></i>หากพบปัญหาในการใช้งาน สามารถติดต่อผู้ดูแลระบบผ่านเมนู "เกี่ยวกับ" หรือแจ้งผ่านอีเมลที่ระบุไว้ในหน้าเว็บไซต์</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-100 text-gray-500 text-center py-4 mt-auto border-t border-gray-200">
        <div class="container mx-auto px-4 flex flex-col items-center gap-2">
            <span>&copy; 2025 ระบบจองห้องประชุมออนไลน์</span>
        </div>
    </footer>
</body>
</html>
