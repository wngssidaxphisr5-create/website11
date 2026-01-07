<?php
session_start();
// เชื่อมต่อฐานข้อมูล
try {
    $db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('เชื่อมต่อไม่ได้: ' . $e->getMessage());
}
$rooms = [
    'ห้องประชุมห้วยทราย 1',
    'ห้องประชุมห้วยทราย 2',
    'ห้องประชุมห้วยทราย 3'
];
function isRoomInUse($booking_time, $end_time) {
    $now = strtotime(date('H:i'));
    $start = strtotime($booking_time);
    $end = strtotime($end_time);
    return ($now >= $start && $now < $end);
}

// Logic สำหรับ admin หรือเจ้าของ booking ยกเลิกการจอง
if (
    isset($_SESSION['user']) &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['cancel_booking_id'])
) {
    // ตรวจสอบว่าเป็น admin หรือเป็นเจ้าของ booking
    $bookingId = $_POST['cancel_booking_id'];
    $stmt = $db->prepare('SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ?');
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($booking) {
        $isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
        $isOwner = ($_SESSION['user'] === $booking['username']);
        if ($isAdmin || $isOwner) {
            $stmt = $db->prepare('DELETE FROM bookings WHERE id = ?');
            $stmt->execute([$bookingId]);
            $_SESSION['cancel_success'] = 'ยกเลิกการจองเรียบร้อยแล้ว';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สถานะห้องประชุม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
    <style>
@keyframes slide-down {
  0% { transform: translateY(-40px); opacity: 0; }
  100% { transform: translateY(0); opacity: 1; }
}
.animate-slide-down {
  animation: slide-down 0.4s cubic-bezier(.4,2,.6,1) both;
}
</style>
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900">
<?php include 'navbar.php'; ?>
    <main class="container mx-auto px-4 flex-1 mt-8">
        <h1 class="text-2xl font-bold mb-6 text-center">สถานะห้องประชุม</h1>
        <!-- Toast แจ้งเตือนยกเลิกการจอง -->
        <?php if (!empty($_SESSION['cancel_success'])): ?>
        <div id="toast-cancel" class="fixed top-20 right-6 z-50 flex items-center w-auto max-w-xs p-4 mb-4 text-gray-900 bg-yellow-100 rounded-lg shadow-lg animate-slide-down">
            <svg class="w-6 h-6 text-yellow-600 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" /></svg>
            <span class="font-semibold"><?php echo $_SESSION['cancel_success']; ?></span>
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('toast-cancel').style.display = 'none';
            }, 2500);
        </script>
        <?php unset($_SESSION['cancel_success']); ?>
        <?php endif; ?>
        <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">ชื่อห้องประชุม</th>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">สถานะ</th>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">เวลาเริ่ม</th>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">เวลาสิ้นสุด</th>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">วันที่จอง</th>
                    <th class="py-3 px-4 border-b text-left text-blue-700 font-normal">จัดการ</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rooms as $room):
                // ดึงการจองล่าสุดของแต่ละห้อง (วันนี้หรืออนาคต)
                $stmt = $db->prepare('SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.room = ? AND b.booking_date >= CURDATE() AND b.status != "rejected" ORDER BY b.booking_date, b.booking_time LIMIT 1');
                $stmt->execute([$room]);
                $booking = $stmt->fetch(PDO::FETCH_ASSOC);
                $status = 'ว่าง';
                $start = '-';
                $end = '-';
                $date = '-';
                $cancel_btn = '';
                if ($booking) {
                    if (isRoomInUse($booking['booking_time'], $booking['end_time']) && $booking['booking_date'] == date('Y-m-d')) {
                        $status = '<span class="text-yellow-600">กำลังใช้งานโดย ' . htmlspecialchars($booking['username']) . '</span>';
                    } else {
                        $status = '<span class="text-red-600">ถูกจองโดย ' . htmlspecialchars($booking['username']) . '</span>';
                    }
                    $start = htmlspecialchars(substr($booking['booking_time'],0,5));
                    $end = htmlspecialchars(substr($booking['end_time'],0,5));
                    $date = htmlspecialchars($booking['booking_date']);
                    // ปุ่มยกเลิกสำหรับ admin หรือเจ้าของ booking
                    if (isset($_SESSION['user'])) {
                        $isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
                        $isOwner = ($_SESSION['user'] === $booking['username']);
                        if ($isAdmin || $isOwner) {
                            $cancel_btn = '<form method="post" style="display:inline-block;"><input type="hidden" name="cancel_booking_id" value="' . $booking['id'] . '"><button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">ยกเลิกการจอง</button></form>';
                        }
                    }
                } else {
                    $status = '<span class="text-green-600">ห้องว่าง</span>';
                }
                echo '<tr class="hover:bg-gray-50">';
                echo '<td class="py-2 px-4 border-b">' . htmlspecialchars($room) . '</td>';
                echo '<td class="py-2 px-4 border-b">' . $status . '</td>';
                echo '<td class="py-2 px-4 border-b">' . $start . '</td>';
                echo '<td class="py-2 px-4 border-b">' . $end . '</td>';
                echo '<td class="py-2 px-4 border-b">' . $date . '</td>';
                echo '<td class="py-2 px-4 border-b">' . ($cancel_btn ? $cancel_btn : '-') . '</td>';
                echo '</tr>';
            endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php if (!empty($_SESSION['booking_success'])): ?>
    <div id="toast-success" class="fixed top-20 right-6 z-50 flex items-center w-auto max-w-xs p-4 mb-4 text-gray-900 bg-green-100 rounded-lg shadow-lg animate-slide-down">
        <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
        <span class="font-semibold"><?php echo $_SESSION['booking_success']; ?></span>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('toast-success').style.display = 'none';
        }, 2500);
    </script>
    <?php unset($_SESSION['booking_success']); ?>
<?php endif; ?>
    </main>
    <footer class="bg-gray-100 text-gray-500 text-center py-4 mt-auto border-t border-gray-200">
        <div class="container mx-auto px-4">
            &copy; 2025 ระบบจองห้องประชุมออนไลน์
        </div>
    </footer>
</body>
</html>
