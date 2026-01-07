<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit();
}
$logfile = __DIR__ . '/login_log.txt';
$logins = [];
if (file_exists($logfile)) {
    $lines = file($logfile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($datetime, $username, $ip) = explode("\t", $line);
        $logins[] = [
            'datetime' => $datetime,
            'username' => $username,
            'ip' => $ip
        ];
    }
}
?><!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - ประวัติการเข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Noto Sans Thai',sans-serif; }
        .eye-gradient {
            background: linear-gradient(135deg,#6366f1 0%,#ec4899 100%);
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 3.2rem;
            height: 3.2rem;
            box-shadow: 0 2px 12px 0 rgba(59,130,246,0.10);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-pink-50 to-yellow-50 min-h-screen flex flex-col">
    <?php include 'navbar.php'; ?>
    <main class="flex-1 flex items-center justify-center py-8 min-h-[80vh]">
    <div class="w-full max-w-3xl mx-auto bg-white rounded-2xl shadow-2xl p-8 border border-blue-100 flex flex-col items-center justify-center">
        <div class="flex items-center gap-4 mb-6">
            <span class="eye-gradient">
                <svg class="w-8 h-8" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </span>
            <div>
                <h1 class="text-3xl font-extrabold text-blue-900 mb-1">ประวัติการเข้าสู่ระบบ</h1>
                <div class="text-gray-500 text-base">ดูรายชื่อผู้ใช้งานที่เข้าสู่ระบบล่าสุด</div>
            </div>
        </div>
        <div class="overflow-x-auto rounded-xl border border-blue-100 bg-gradient-to-r from-blue-50 via-pink-50 to-yellow-50 w-full">
        <table class="min-w-full text-sm text-gray-700 text-center">
            <thead>
                <tr class="bg-gradient-to-r from-blue-100 via-pink-100 to-yellow-100">
                    <th class="py-2 px-3 border-b font-bold text-blue-900 whitespace-nowrap text-center">วันเวลา</th>
                    <th class="py-2 px-3 border-b font-bold text-blue-900 whitespace-nowrap text-center">ชื่อผู้ใช้</th>
                    <th class="py-2 px-3 border-b font-bold text-blue-900 whitespace-nowrap text-center">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_reverse($logins) as $log): ?>
                <tr class="hover:bg-blue-50">
                    <td class="py-1 px-3 border-b whitespace-nowrap text-center align-middle"><?php echo htmlspecialchars($log['datetime']); ?></td>
                    <td class="py-1 px-3 border-b font-semibold text-blue-700 whitespace-nowrap text-center align-middle"><?php echo htmlspecialchars($log['username']); ?></td>
                    <td class="py-1 px-3 border-b whitespace-nowrap text-center align-middle"><?php echo htmlspecialchars($log['ip']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($logins)): ?>
                <tr><td colspan="3" class="text-center py-4 text-gray-400">ไม่มีข้อมูล</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
    </main>
</body>
</html>
