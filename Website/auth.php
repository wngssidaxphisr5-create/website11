<?php
session_start();
$error = '';
$success = '';
$showForm = 'login'; // default
if (isset($_GET['form']) && $_GET['form'] === 'register') {
    $showForm = 'register';
}
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new PDO('mysql:host=db;dbname=meetingdb;charset=utf8mb4', 'meetinguser', 'meetingpass');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if (isset($_POST['action']) && $_POST['action'] === 'register') {
            // Register
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $password2 = $_POST['password2'];
            if (strlen($username) < 3 || strlen($password) < 4) {
                $error = 'ชื่อผู้ใช้หรือรหัสผ่านสั้นเกินไป';
                $showForm = 'register';
            } elseif ($password !== $password2) {
                $error = 'รหัสผ่านทั้งสองช่องไม่ตรงกัน';
                $showForm = 'register';
            } else {
                $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
                $stmt->execute([$username]);
                if ($stmt->fetch()) {
                    $error = 'ชื่อผู้ใช้นี้ถูกใช้แล้ว';
                    $showForm = 'register';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
                    $stmt->execute([$username, $hash, 'user']);
                    $success = 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ';
                    $showForm = 'login';
                }
            }
        } else {
            // Login
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                if (!empty($user['is_blocked'])) {
                    $error = 'บัญชีนี้ถูกบล็อก กรุณาติดต่อผู้ดูแลระบบ';
                } else {
                    $_SESSION['user'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    // --- Visitor Counter: count only on first login in session ---
                    if (empty($_SESSION['counted'])) {
                        $counter_file = __DIR__ . '/counter.txt';
                        if (file_exists($counter_file)) {
                            $fp = fopen($counter_file, 'c+');
                            if (flock($fp, LOCK_EX)) {
                                $count = (int)fgets($fp);
                                $count++;
                                rewind($fp);
                                fwrite($fp, $count . "\n");
                                fflush($fp);
                                flock($fp, LOCK_UN);
                            }
                            fclose($fp);
                        } else {
                            file_put_contents($counter_file, "1\n");
                        }
                        $_SESSION['counted'] = true;
                        // --- Log login ---
                        $logfile = __DIR__ . '/login_log.txt';
                        $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
                        $logline = date('Y-m-d H:i:s') . "\t" . $user['username'] . "\t" . $ip . "\n";
                        file_put_contents($logfile, $logline, FILE_APPEND | LOCK_EX);
                        // --- End Log login ---
                    }
                    // --- End Visitor Counter ---
                    header('Location: index.php');
                    exit();
                }
            } else {
                $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            }
        }
    } catch (PDOException $e) {
        $error = 'เชื่อมต่อไม่ได้: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ / สมัครสมาชิก</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Sty.css">
    <meta name="theme-color" content="#ffffff">
    <style>
        body, html {
            font-family: 'Noto Sans Thai', sans-serif;
            background: #fff;
            min-height: 100vh;
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            height: 100vh;
        }
        .container-auth {
            background: #fff;
            border-radius: 2.5rem;
            box-shadow: 0 12px 48px 0 rgba(31,38,135,0.18), 0 2px 24px 0 rgba(59,130,246,0.10), 0 0 0 1px #e0e7ef;
            position: relative;
            overflow: hidden;
            width: 820px;
            max-width: 98vw;
            min-height: 520px;
            display: flex;
            align-items: stretch;
            box-sizing: border-box;
        }
        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s cubic-bezier(.77,0,.18,1);
            z-index: 2;
            width: 50%;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 0 32px;
            box-sizing: border-box;
        }
        .form-container form {
            margin: auto;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        .form-container form {
            margin: auto 0;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .sign-in-container {
            left: 0;
        }
        .sign-up-container {
            left: 0;
            opacity: 0;
            z-index: 1;
        }
        .container-auth.right-panel-active .sign-in-container {
            transform: translateX(100%);
            opacity: 0;
            z-index: 1;
        }
        .container-auth.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            transition: all 0.6s ease-in-out;
        }
        .container-auth .sign-in-container,
        .container-auth .sign-up-container {
            transition: all 0.6s ease-in-out;
        }
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }
        .overlay {
            background: linear-gradient(120deg, #3b82f6 0%, #f472b6 100%);
            background-repeat: no-repeat;
            background-size: cover;
            color: #fff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s cubic-bezier(.77,0,.18,1);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .container-auth.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }
        .container-auth.right-panel-active .overlay {
            transform: translateX(50%);
        }
        .overlay-panel {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            top: 0;
            height: 100%;
            width: 50%;
            text-align: center;
            transition: all 0.6s ease-in-out;
            box-sizing: border-box;
            padding: 0 24px;
            z-index: 2;
            background: linear-gradient(120deg, #3b82f6 0%, #f472b6 100%);
            /* ป้องกันเห็นเนื้อหาด้านหลัง */
            /* สามารถปรับเป็น background: #fff; หรือสีอื่นได้ตามต้องการ */
            background: transparent; /* หรือ background: inherit; */
        }
        .overlay-left {
            left: 0;
        }
        .overlay-right {
            right: 0;
        }
        .container-auth .form-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: #3b82f6;
        }
        .container-auth .form-subtitle {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }
        .container-auth input[type="text"],
        .container-auth input[type="password"] {
            width: 100%;
            padding: 0.8rem 1.1rem;
            margin: 0.4rem 0 1rem 0;
            border: 1.5px solid #e0e7ef;
            border-radius: 1.2rem;
            background: #f8fafc;
            font-size: 1rem;
            color: #22223b;
            outline: none;
            transition: border 0.2s;
            box-sizing: border-box;
        }
        .container-auth input[type="text"]:focus,
        .container-auth input[type="password"]:focus {
            border: 1.5px solid #3b82f6;
        }
        .container-auth button {
            border-radius: 2rem;
            border: none;
            background: linear-gradient(90deg, #f472b6 0%, #facc15 50%, #3b82f6 100%);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            padding: 0.7rem 2.2rem;
            letter-spacing: 0.5px;
            margin-top: 0.3rem;
            margin-bottom: 0.3rem;
            box-shadow: 0 2px 8px 0 rgba(59,130,246,0.10);
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .container-auth button:hover, .container-auth button:focus {
            transform: scale(1.08);
            box-shadow:
                0 0 8px 2px #ff00cc88,
                0 0 12px 3px #3333ff66,
                0 0 16px 4px #00ffcc44,
                0 0 20px 5px #ffff0033,
                0 2px 8px 0 rgba(59,130,246,0.10);
            filter: brightness(1.10) saturate(1.1);
        }
        .container-auth button:active {
            transform: scale(0.97);
        }
        .container-auth .error-message {
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 1rem;
            padding: 0.7rem 1.2rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .container-auth .success-message {
            background: #d1fae5;
            color: #047857;
            border-radius: 1rem;
            padding: 0.7rem 1.2rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        @media (max-width: 900px) {
            .container-auth { width: 99vw; min-width: 0; }
            .form-container { padding: 0 12px; }
            .overlay-panel { padding: 0 10px; }
        }
        @media (max-width: 700px) {
            .container-auth { flex-direction: column; min-height: 600px; width: 99vw; border-radius: 1.2rem; }
            .form-container, .overlay-container, .overlay-panel { width: 100% !important; left: 0 !important; right: 0 !important; border-radius: 0 !important; }
            .overlay { left: 0 !important; width: 100% !important; border-radius: 0 !important; }
            .form-container { position: relative !important; min-height: 320px; }
            .form-container form { min-height: 340px; }
            .overlay-panel { padding: 0 4vw; }
        }
 </style>
 <script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('container-auth');
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    if (signUpButton && signInButton && container) {
        signUpButton.addEventListener('click', () => {
            container.classList.add('right-panel-active');
        });
        signInButton.addEventListener('click', () => {
            container.classList.remove('right-panel-active');
        });
    }
});
</script>
 <body class="min-h-screen flex items-center justify-center text-gray-900 relative">
            <div id="container-auth" class="container-auth<?php if ($showForm === 'register') echo ' right-panel-active'; ?>">
                    <!-- GIF Example -->
                    <div style="width:100%;display:flex;justify-content:center;margin-bottom:18px;">
                            <img src="https://media.giphy.com/media/g9582DNuQppxC/giphy.gif" alt="Animated" style="max-width:120px;border-radius:1rem;box-shadow:0 2px 8px rgba(59,130,246,0.10);" />
                    </div>
                    <!-- Sign In -->
                    <div class="form-container sign-in-container">
                            <form method="post" autocomplete="on" style="width:100%;max-width:340px;">
                                    <h1 class="form-title">เข้าสู่ระบบ</h1>
                                    <p class="form-subtitle">เข้าสู่ระบบเพื่อจองห้องประชุม</p>
                                    <?php if ($error && !$success): ?>
                                            <div class="error-message"><?php echo $error; ?></div>
                                    <?php endif; ?>
                                    <input type="hidden" name="action" value="login" />
                                    <input type="text" name="username" placeholder="ชื่อผู้ใช้" required autocomplete="username" />
                                    <input type="password" name="password" placeholder="รหัสผ่าน" required autocomplete="current-password" />
                                    <button type="submit">เข้าสู่ระบบ</button>
                            </form>
                    </div>
                    <!-- Sign Up -->
                    <div class="form-container sign-up-container">
                            <form method="post" autocomplete="on" style="width:100%;max-width:340px;">
                                    <h1 class="form-title">สมัครสมาชิก</h1>
                                    <p class="form-subtitle">สร้างบัญชีใหม่เพื่อจองห้องประชุม</p>
                                    <?php if ($success): ?>
                                            <div class="success-message"><?php echo $success; ?></div>
                                    <?php elseif ($error): ?>
                                            <div class="error-message"><?php echo $error; ?></div>
                                    <?php endif; ?>
                                    <input type="hidden" name="action" value="register" />
                                    <input type="text" name="username" placeholder="ชื่อผู้ใช้" required autocomplete="username" />
                                    <input type="password" name="password" placeholder="รหัสผ่าน" required autocomplete="new-password" />
                                    <input type="password" name="password2" placeholder="ยืนยันรหัสผ่าน" required autocomplete="new-password" />
                                    <button type="submit">สมัครสมาชิก</button>
                            </form>
                    </div>
                    <!-- Overlay -->
                    <div class="overlay-container">
                            <div class="overlay">
                                        <div class="overlay-panel overlay-left">
                                            <h1 style="font-size:2.1rem;font-weight:800;">ยินดีต้อนรับกลับ!</h1>
                                            <p style="margin:1.2rem 0 2rem 0;">หากคุณมีบัญชีอยู่แล้ว กรุณาเข้าสู่ระบบเพื่อใช้งานระบบจองห้องประชุม</p>
                                            <button class="ghost" id="signIn" type="button">เข้าสู่ระบบ</button>
                                        </div>
                                        <div class="overlay-panel overlay-right">
                                            <h1 style="font-size:2.1rem;font-weight:800;">เริ่มต้นการเดินทางใหม่!</h1>
                                            <p style="margin:1.2rem 0 2rem 0;">ยังไม่มีบัญชี? สมัครสมาชิกเพื่อจองห้องประชุมกับเรา</p>
                                            <button class="ghost" id="signUp" type="button">สมัครสมาชิก</button>
                                        </div>
                                        <!-- Water Wave SVG Effect -->
                                        <svg class="wave-effect" viewBox="0 0 900 150" preserveAspectRatio="none" style="position:absolute;bottom:0;left:0;width:100%;height:80px;z-index:1;pointer-events:none;">
                                        <defs>
                                            <linearGradient id="waveGradient" x1="0" y1="0" x2="1" y2="0">
                                            <stop offset="0%" stop-color="#3b82f6"/>
                                            <stop offset="100%" stop-color="#f472b6"/>
                                            </linearGradient>
                                        </defs>
                                        <path d="M0,60 C150,120 350,0 600,80 C800,140 900,40 900,40 L900,150 L0,150 Z" fill="url(#waveGradient)">
                                            <animate attributeName="d" dur="4s" repeatCount="indefinite"
                                            values="M0,60 C150,120 350,0 600,80 C800,140 900,40 900,40 L900,150 L0,150 Z;
                                                M0,80 C200,40 400,140 600,60 C800,0 900,100 900,100 L900,150 L0,150 Z;
                                                M0,60 C150,120 350,0 600,80 C800,140 900,40 900,40 L900,150 L0,150 Z"/>
                                        </path>
                                        </svg>
                            </div>
                    </div>
            </div>
    </body>
</html>

