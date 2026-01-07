<?php
// update_booking_status.php: อัปเดตสถานะการจองที่หมดเวลาให้เป็นว่าง
require_once 'db.php';

// อัปเดตสถานะ bookings ที่หมดเวลา (end_time < เวลาปัจจุบัน) ให้เป็น rejected (ไม่จำกัดเฉพาะ approved)
$sql = "UPDATE bookings SET status = 'rejected' WHERE status != 'rejected' AND CONCAT(booking_date, ' ', end_time) < NOW()";
$pdo->exec($sql);
$message = "อัปเดตสถานะการจองเรียบร้อยแล้ว";
?>
<!DOCTYPE html>
<html lang="th">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>อัปเดตสถานะการจอง</title>
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
	<style>
		body {
			background: #f8fafc;
			color: #222;
			font-family: 'Noto Sans Thai', sans-serif;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.container {
			background: #fff;
			border-radius: 1.5rem;
			box-shadow: 0 4px 24px 0 rgba(0,0,0,0.08);
			padding: 2.5rem 2rem;
			max-width: 400px;
			width: 100%;
			text-align: center;
		}
		.success {
			background: #e0f7fa;
			color: #00796b;
			padding: 1.2rem 1rem;
			border-radius: 1rem;
			font-size: 1.1rem;
			margin-bottom: 1.5rem;
		}
		.btn {
			display: inline-block;
			background: #2563eb;
			color: #fff;
			padding: 0.7rem 1.5rem;
			border-radius: 0.7rem;
			text-decoration: none;
			font-weight: 600;
			margin-top: 1rem;
			transition: background 0.2s;
		}
		.btn:hover {
			background: #1e40af;
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="success">
			<?php echo $message; ?>
		</div>
		<a href="room_status.php" class="btn">กลับไปหน้าสถานะห้องประชุม</a>
	</div>
</body>
</html>


