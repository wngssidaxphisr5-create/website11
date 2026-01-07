<?php // navbar.php: Navbar สำหรับทุกหน้า ใช้ Tailwind และรองรับ session ?>
<nav class="bg-gray-900 shadow">
    <div class="container mx-auto px-4 py-3 flex flex-wrap items-center justify-between">
        <a class="text-white text-xl font-bold" href="index.php">จองห้องประชุม</a>
        <button class="block md:hidden text-white" onclick="document.getElementById('menu').classList.toggle('hidden')">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <div class="w-full md:w-auto hidden md:flex md:items-center" id="menu">
            <ul class="flex flex-col md:flex-row md:space-x-6 mt-3 md:mt-0">
                <li>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition block border border-gray-800" href="index.php">หน้าแรก</a>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="relative flex items-center">
                            <button onclick="document.getElementById('adminDropdown').classList.toggle('hidden')" class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-blue-400 border border-gray-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                Admin
                            </button>
                            <div id="adminDropdown" class="absolute right-0 top-full min-w-[180px] bg-gray-900 rounded-xl shadow-xl py-2 mt-2 hidden z-50 border border-gray-800">
                                <a href="profile.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium border-t border-gray-800 shadow transition">โปรไฟล์</a>
                                <a href="admin.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-t-xl shadow transition border-b border-gray-800">จัดการผู้ใช้งาน</a>
                                <a href="admin_log.php" class="block px-4 py-2 bg-gray-900 hover:bg-pink-900 text-pink-200 font-medium border-t border-gray-800 shadow transition">ประวัติการผู้เข้าชม</a>
                                <a href="manage_room_images.php" class="block px-4 py-2 bg-gray-900 hover:bg-blue-900 text-white font-medium border-t border-gray-800 shadow transition">เปลี่ยนรูปห้องประชุม</a>
                                <a href="logout.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-b-xl shadow transition border-t border-gray-800">ออกจากระบบ</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="relative flex items-center">
                            <button onclick="document.getElementById('userDropdown').classList.toggle('hidden')" class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-blue-400 border border-gray-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <?php echo htmlspecialchars($_SESSION['user']); ?>
                            </button>
                            <div id="userDropdown" class="absolute right-0 top-full min-w-[160px] bg-gray-900 rounded-xl shadow-xl py-2 mt-2 hidden z-50 border border-gray-800">
                                <a href="profile.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-t-xl shadow transition border-b border-gray-800">โปรไฟล์</a>
                                <a href="logout.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-b-xl shadow transition border-t border-gray-800">ออกจากระบบ</a>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="relative flex items-center">
                        <button onclick="document.getElementById('guestDropdown').classList.toggle('hidden')" class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-blue-400 border border-gray-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                            ล็อกอิน
                        </button>
                        <div id="guestDropdown" class="absolute right-0 top-full min-w-[160px] bg-gray-900 rounded-xl shadow-xl py-2 mt-2 hidden z-50 border border-gray-800">
                            <a href="login.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-t-xl shadow transition border-b border-gray-800">เข้าสู่ระบบ</a>
                            <a href="register.php" class="block px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-b-xl shadow transition border-t border-gray-800">สมัครสมาชิก</a>
                        </div>
                    </li>
                <?php endif; ?>
                <li>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition block border border-gray-800" href="room_status.php">สถานะห้องประชุม</a>
                </li>
                <li>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition block border border-gray-800" href="about.php">เกี่ยวกับ</a>
                </li>
                    </li>
                <li>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white font-medium px-4 py-2 rounded-lg shadow transition block border border-gray-800" href="manual.php">คู่มือการใช้งานเว็ปไซต์</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
