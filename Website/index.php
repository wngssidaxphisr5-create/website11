<?php
session_start();
// --- Visitor Counter (read only) ---
$counter_file = __DIR__ . '/counter.txt';
if (file_exists($counter_file)) {
	$count = (int)file_get_contents($counter_file);
} else {
	$count = 0;
}
// --- End Visitor Counter ---
// เชื่อมต่อฐานข้อมูล MySQL meetingdb
try {
	$db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
	$db = null;
}
// รับ POST ฟอร์มจองห้องและยกเลิกการจอง
$booking_message = '';
$booking_success = false;
if ($db && isset($_SESSION['user']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
	// ยกเลิกการจอง
	if (isset($_POST['cancel_booking_id'])) {
		$stmt = $db->prepare('DELETE FROM bookings WHERE id = ? AND user_id = (SELECT id FROM users WHERE username = ?)');
		$stmt->execute([$_POST['cancel_booking_id'], $_SESSION['user']]);
		$booking_message = '<div class="bg-yellow-900 text-yellow-200 p-3 rounded mb-4 text-center">ยกเลิกการจองเรียบร้อย</div>';
	}
	// รับ POST ฟอร์มจองห้อง
	else if (isset($_POST['room'], $_POST['booking_date'], $_POST['booking_time'], $_POST['end_time'])) {
		// หา user_id จาก username
		$stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
		$stmt->execute([$_SESSION['user']]);
		$user = $stmt->fetch(PDO::FETCH_ASSOC);
		if ($user) {
			$user_id = $user['id'];
			// ตรวจสอบว่าห้องนี้ถูกจองวัน/เวลานั้นแล้วหรือยัง
			$stmt = $db->prepare('SELECT * FROM bookings WHERE room = ? AND booking_date = ? AND ((booking_time < ? AND end_time > ?) OR (booking_time < ? AND end_time > ?))');
			$stmt->execute([
				$_POST['room'],
				$_POST['booking_date'],
				$_POST['end_time'], $_POST['end_time'],
				$_POST['booking_time'], $_POST['booking_time']
			]);
			if ($stmt->fetch()) {
				$booking_message = '<div class="bg-red-900 text-red-200 p-3 rounded mb-4 text-center">มีผู้จองห้องนี้ในวันและเวลาดังกล่าวแล้ว</div>';
			} else {
				// บันทึกการจอง
				$stmt = $db->prepare('INSERT INTO bookings (user_id, room, booking_date, booking_time, end_time) VALUES (?, ?, ?, ?, ?)');
				$stmt->execute([$user_id, $_POST['room'], $_POST['booking_date'], $_POST['booking_time'], $_POST['end_time']]);
				$booking_message = '<div class="bg-green-900 text-green-200 p-3 rounded mb-4 text-center">จองห้องสำเร็จ!</div>';
				$booking_success = true;
			}
		}
	}
}

// ดึง path รูปห้องประชุมจากฐานข้อมูล room_images
$room_images = [
	'ห้องประชุมห้วยทราย 1' => 'meetingroom.jpg',
	'ห้องประชุมห้วยทราย 2' => 'meetingroom.jpg',
	'ห้องประชุมห้วยทราย 3' => 'meetingroom.jpg',
];
if ($db) {
	try {
		$stmt = $db->query('SELECT room, image_path FROM room_images');
		while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
			if (!empty($row['image_path']) && file_exists($row['image_path'])) {
				$room_images[$row['room']] = $row['image_path'] . '?v=' . filemtime($row['image_path']);
			}
		}
	} catch (Exception $e) {}
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก | ระบบจองห้องประชุมออนไลน์</title>
		<script src="https://cdn.tailwindcss.com"></script>
		<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="Sty.css">
</head>
<body class="bg-white min-h-screen flex flex-col text-gray-900">
		<!-- Navbar -->
		<?php include 'navbar.php'; ?>

		<!-- Hero Section -->
		<header class="bg-white shadow py-10 mb-8">
			<div class="container mx-auto px-4 text-center">
				<h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-2">ระบบจองห้องประชุมออนไลน์</h1>
				<p class="text-lg text-gray-600">จองห้องประชุมได้ง่าย สะดวก รวดเร็ว ทุกที่ทุกเวลา</p>
			</div>
		</header>

		<!-- ห้องประชุมที่เปิดให้จอง -->
		<section class="container mx-auto px-4 mb-10 flex-1">
			<!-- Toast แจ้งเตือนจองสำเร็จ -->
			<?php if (!empty($booking_success)): ?>
			<div id="bookingToast" class="fixed right-6 z-50 px-7 py-4 rounded-2xl shadow-2xl border-2 border-green-300 bg-gradient-to-r from-green-500 via-green-400 to-green-500 flex items-center gap-4 animate-fade-in-down"
				style="min-width:240px; top: 90px; box-shadow: 0 8px 32px 0 rgba(34,197,94,0.25);">
				<div class="flex items-center justify-center w-12 h-12 rounded-full bg-white/30 border-2 border-green-200 shadow">
					<svg class="w-8 h-8 text-white drop-shadow" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="white" stroke-width="2.5" fill="none"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 12.5l3 3 5-5" stroke="#fff" stroke-width="2.5"/></svg>
				</div>
				<div class="flex flex-col">
					<span class="font-bold text-lg text-white drop-shadow">จองห้องสำเร็จ!</span>
					<span class="text-white/80 text-sm mt-1">ระบบบันทึกการจองของคุณเรียบร้อย</span>
				</div>
			</div>
			<script>
			setTimeout(function(){
				var toast = document.getElementById('bookingToast');
				if (toast) toast.style.opacity = 0;
			}, 2200);
			setTimeout(function(){
				var toast = document.getElementById('bookingToast');
				if (toast) toast.style.display = 'none';
			}, 2600);
			</script>
			<style>
			@keyframes fade-in-down {
				0% { opacity: 0; transform: translateY(-30px); }
				100% { opacity: 1; transform: translateY(0); }
			}
			.animate-fade-in-down { animation: fade-in-down 0.5s cubic-bezier(.4,0,.2,1); }
			</style>
			<?php endif; ?>
			<h2 class="text-2xl font-semibold text-center mb-6 text-gray-900">เลือกห้องประชุมที่ต้องการจอง</h2>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-8 justify-items-center">
				<!-- Card ห้องประชุม A -->
				  <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xs flex flex-col border border-gray-200">
					  <img src="<?php echo htmlspecialchars($room_images['ห้องประชุมห้วยทราย 1']); ?>" class="h-40 w-full object-cover" alt="ห้องประชุม A">
					<div class="p-5 flex-1 flex flex-col">
							<h5 class="text-xl font-bold mb-2 text-gray-900">ห้องประชุมห้วยทราย 1</h5>
							<p class="text-gray-600 mb-1">ความจุ 40 คน | มีโปรเจคเตอร์</p>
							<?php
							// แสดงชื่อผู้จองห้องนี้ (จองวันนี้หรือถัดไป)
														if ($db) {
															try {
																$stmt = $db->prepare('SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.room = ? AND b.booking_date >= CURDATE() AND b.status != "rejected" ORDER BY b.booking_date, b.booking_time LIMIT 1');
																$stmt->execute(['ห้องประชุมห้วยทราย 1']);
																$booking = $stmt->fetch(PDO::FETCH_ASSOC);
																if ($booking) {
																	echo '<div class="text-sm text-yellow-600 mb-2">จองโดย: ' . htmlspecialchars($booking['username']) . ' วันที่ ' . htmlspecialchars($booking['booking_date']) . ' เวลา ' . htmlspecialchars(substr($booking['booking_time'],0,5)) . ' - ' . htmlspecialchars(substr($booking['end_time'],0,5)) . '</div>';
																	$roomAvailableA = false;
																} else {
																	echo '<div class="text-sm text-green-600 mb-2">ห้องว่าง</div>';
																	$roomAvailableA = true;
																}
															} catch (Exception $e) { echo '<div class="text-sm text-red-400 mb-2">DB error</div>'; $roomAvailableA = false; }
														} else {
															echo '<div class="text-red-400">ไม่สามารถเชื่อมต่อฐานข้อมูล</div>';
															$roomAvailableA = false;
														}
														?>
														<?php if (isset($_SESSION['user']) && $roomAvailableA): ?>
															<button onclick="openBookingModal('ห้องประชุมห้วยทราย 1')" class="mt-auto inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded text-center transition w-full">จองห้องนี้</button>
														<?php elseif (!isset($_SESSION['user'])): ?>
															<a href="login.php" class="mt-auto inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded text-center transition w-full">เข้าสู่ระบบเพื่อจอง</a>
														<?php endif; ?>
					</div>
				</div>
				<!-- Card ห้องประชุม B -->
				  <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xs flex flex-col border border-gray-200">
					  <img src="<?php echo htmlspecialchars($room_images['ห้องประชุมห้วยทราย 2']); ?>" class="h-40 w-full object-cover" alt="ห้องประชุม B">
					<div class="p-5 flex-1 flex flex-col">
							<h5 class="text-xl font-bold mb-2 text-gray-900">ห้องประชุมห้วยทราย 2</h5>
							<p class="text-gray-600 mb-1">ความจุ 20 คน | กระดานไวท์บอร์ด</p>
							<?php
							if ($db) {
								try {
									$stmt = $db->prepare('SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.room = ? AND b.booking_date >= CURDATE() AND b.status != "rejected" ORDER BY b.booking_date, b.booking_time LIMIT 1');
									$stmt->execute(['ห้องประชุมห้วยทราย 2']);
									$booking = $stmt->fetch(PDO::FETCH_ASSOC);
									if ($booking) {
										echo '<div class="text-sm text-yellow-600 mb-2">จองโดย: ' . htmlspecialchars($booking['username']) . ' วันที่ ' . htmlspecialchars($booking['booking_date']) . ' เวลา ' . htmlspecialchars(substr($booking['booking_time'],0,5)) . ' - ' . htmlspecialchars(substr($booking['end_time'],0,5)) . '</div>';
										$roomAvailableB = false;
									} else {
										echo '<div class="text-sm text-green-600 mb-2">ห้องว่าง</div>';
										$roomAvailableB = true;
									}
								} catch (Exception $e) { echo '<div class="text-sm text-red-400 mb-2">DB error</div>'; $roomAvailableB = false; }
							} else {
								echo '<div class="text-red-400">ไม่สามารถเชื่อมต่อฐานข้อมูล</div>';
								$roomAvailableB = false;
							}
							?>
							<?php if (isset($_SESSION['user']) && $roomAvailableB): ?>
								<button onclick="openBookingModal('ห้องประชุมห้วยทราย 2')" class="mt-auto inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded text-center transition w-full">จองห้องนี้</button>
							<?php elseif (!isset($_SESSION['user'])): ?>
								<a href="login.php" class="mt-auto inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded text-center transition w-full">เข้าสู่ระบบเพื่อจอง</a>
							<?php endif; ?>
					</div>
				</div>
				<!-- Card ห้องประชุม C -->
				  <div class="bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-xs flex flex-col border border-gray-200">
					  <img src="<?php echo htmlspecialchars($room_images['ห้องประชุมห้วยทราย 3']); ?>" class="h-40 w-full object-cover" alt="ห้องประชุม C">
					<div class="p-5 flex-1 flex flex-col">
							<h5 class="text-xl font-bold mb-2 text-gray-900">ห้องประชุมห้วยทราย 3</h5>
							<p class="text-gray-600 mb-1">ความจุ 20 คน | ห้องประชุมขนาดเล็ก</p>
							<?php
							if ($db) {
								try {
									$stmt = $db->prepare('SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.room = ? AND b.booking_date >= CURDATE() AND b.status != "rejected" ORDER BY b.booking_date, b.booking_time LIMIT 1');
									$stmt->execute(['ห้องประชุมห้วยทราย 3']);
									$booking = $stmt->fetch(PDO::FETCH_ASSOC);
									if ($booking) {
										echo '<div class="text-sm text-yellow-600 mb-2">จองโดย: ' . htmlspecialchars($booking['username']) . ' วันที่ ' . htmlspecialchars($booking['booking_date']) . ' เวลา ' . htmlspecialchars(substr($booking['booking_time'],0,5)) . ' - ' . htmlspecialchars(substr($booking['end_time'],0,5)) . '</div>';
										$roomAvailableC = false;
									} else {
										echo '<div class="text-sm text-green-600 mb-2">ห้องว่าง</div>';
										$roomAvailableC = true;
									}
								} catch (Exception $e) { echo '<div class="text-sm text-red-400 mb-2">DB error</div>'; $roomAvailableC = false; }
							} else {
								echo '<div class="text-red-400">ไม่สามารถเชื่อมต่อฐานข้อมูล</div>';
								$roomAvailableC = false;
							}
							?>
							<?php if (isset($_SESSION['user']) && $roomAvailableC): ?>
								<button onclick="openBookingModal('ห้องประชุมห้วยทราย 3')" class="mt-auto inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded text-center transition w-full">จองห้องนี้</button>
							<?php elseif (!isset($_SESSION['user'])): ?>
								<a href="login.php" class="mt-auto inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded text-center transition w-full">เข้าสู่ระบบเพื่อจอง</a>
							<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Footer -->
		<footer class="bg-gray-100 text-gray-500 text-center py-4 mt-auto border-t border-gray-200">
			<div class="container mx-auto px-4 flex flex-col items-center gap-2">
				<span>&copy; 2025 ระบบจองห้องประชุมออนไลน์</span>
				<div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-blue-100 via-pink-100 to-yellow-100 shadow border border-blue-200 mt-1">
					<svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
					<span class="font-bold text-blue-700 text-lg">จำนวนผู้เข้าชม</span>
					<span class="font-extrabold text-pink-600 text-xl drop-shadow-sm ml-2"><?php echo number_format($count); ?></span>
				</div>
			</div>
		</footer>
<!-- Modal ฟอร์มจองห้องประชุม -->
<?php if (isset($_SESSION['user'])): ?>
<div id="bookingModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 hidden">
   <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
	   <button onclick="closeBookingModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black text-2xl">&times;</button>
	   <h3 class="text-xl font-bold mb-4 text-gray-900">จองห้องประชุม</h3>
	   <form method="post" id="bookingForm" class="space-y-4">
		   <input type="hidden" name="room" id="bookingRoom">
		   <div>
			   <label class="block text-gray-700 mb-1">ชื่อห้อง</label>
			   <input type="text" id="bookingRoomDisplay" class="w-full bg-white border border-gray-300 rounded px-3 py-2 text-gray-900" disabled>
		   </div>
		   <div>
			   <label class="block text-gray-700 mb-1">วันที่</label>
			   <input type="date" name="booking_date" class="w-full bg-white border border-gray-300 rounded px-3 py-2 text-gray-900" required>
		   </div>
		   <div>
			   <label class="block text-gray-700 mb-1">เวลาเริ่มต้น</label>
			   <input type="time" name="booking_time" class="w-full bg-white border border-gray-300 rounded px-3 py-2 text-gray-900" required>
		   </div>
		   <div>
			   <label class="block text-gray-700 mb-1">เวลาสิ้นสุด</label>
			   <input type="time" name="end_time" class="w-full bg-white border border-gray-300 rounded px-3 py-2 text-gray-900" required>
		   </div>
		   <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded">ยืนยันการจอง</button>
	   </form>
   </div>
</div>
<script>
function openBookingModal(room) {
	document.getElementById('bookingModal').classList.remove('hidden');
	document.getElementById('bookingRoom').value = room;
	document.getElementById('bookingRoomDisplay').value = room;
}
function closeBookingModal() {
	document.getElementById('bookingModal').classList.add('hidden');
}
// ปิด modal อัตโนมัติเมื่อจองสำเร็จ
<?php if (isset($booking_message) && strpos($booking_message, 'จองห้องสำเร็จ') !== false): ?>
setTimeout(function(){ closeBookingModal(); }, 1200);
<?php endif; ?>
</script>
<?php endif; ?>
</body>
</html>
