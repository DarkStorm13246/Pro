<?php
session_start();
require_once 'condb.php';

$page = $_GET['type'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($page === 'teacher') {
        // ล็อคอินอาจารย์ด้วยอีเมล
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND level = 1 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['teacher_login'] = $user['user_id'];
            $_SESSION['teacher_name'] = $user['fullname'];
            $_SESSION['level'] = $user['level'];
            header("Location: teacher/index.php");
            exit();
        } else {
            $error = "อีเมลหรือรหัสผ่านอาจารย์ไม่ถูกต้อง";
        }
    } elseif ($page === 'student') {
        // ล็อคอินนักเรียนด้วยรหัสนักศึกษา
        $stmt = $conn->prepare("SELECT * FROM users WHERE student_id = ? AND level = 2 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_login'] = $user['user_id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['level'] = $user['level'];
            header("Location: student/index.php");
            exit();
        } else {
            $error = "รหัสนักศึกษาหรือรหัสผ่านไม่ถูกต้อง";
        }
    } elseif ($page === 'admin') {
        // ล็อคอินแอดมินด้วยรหัสนักศึกษา
        $stmt = $conn->prepare("SELECT * FROM users WHERE student_id = ? AND level = 0 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_login'] = $user['user_id'];
            $_SESSION['admin_name'] = $user['fullname'];
            $_SESSION['level'] = $user['level'];
            header("Location: admin/index.php");
            exit();
        } else {
            $error = "รหัสผู้ดูเเลระบบหรือรหัสผ่านไม่ถูกต้อง";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap');
        body {
            font-family: 'Kanit', Arial, sans-serif;
            /* background: linear-gradient(135deg, #FF1E00 0%, #d13c2f 100%); */
            background:#1B56FD;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 400px;
            padding: 40px 35px 30px 35px;
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(156,35,32, 0.18);
            border: 1px solid #fff3;
            position: relative;
            overflow: hidden;
        }
        .login-container h2 {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            color: #212121;
            margin-bottom: 28px;
            letter-spacing: 1px;
            z-index: 1;
            position: relative;
        }
        .login-container label {
            font-weight: 600;
            color: #212121;
            margin-bottom: 6px;
            display: block;
            z-index: 1;
        }
        .login-container input[type="text"],
        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin: 10px 0 22px 0;
            border: 1.5px solid #b9b9b9;
            border-radius: 8px;
            font-size: 1.05rem;
            background: #fff7f7;
            color: #212121;
            transition: border 0.2s;
            z-index: 1;
        }
        .login-container input[type="text"]:focus,
        .login-container input[type="email"]:focus,
        .login-container input[type="password"]:focus {
            border: 1.5px solid #43a047;
            outline: none;
            background: #f5fff5;
            color: #212121;
        }
        .login-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #43a047 0%, #388e3c 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(67,160,71, 0.11);
            transition: background 0.2s, transform 0.1s;
            z-index: 1;
        }
        .login-container input[type="submit"]:hover {
            background: linear-gradient(90deg, #59CE8F 0%, #59CE8F 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .error {
            color: #e74c3c;
            background: #fff0f0;
            border: 1px solid #e0b4b4;
            border-radius: 6px;
            padding: 10px 0;
            margin-bottom: 18px;
            text-align: center;
            font-weight: 600;
            z-index: 2;
        }
        @media (max-width: 500px) {
            .login-container {
                width: 95vw;
                padding: 25px 8vw 20px 8vw;
            }
            .login-container h2 {
                font-size: 1.5rem;
            }
        }
        .register-link {
            color: #43a047;
            text-decoration: underline;
            font-weight: 600;
        }
        .register-link:hover {
            color: #388e3c;
        }
        .login-container,
        .login-container * {
            color: #212121 !important;
        }
        .login-container input[type="submit"] {
            color: #fff !important;
        }
        .error, .error * { color: #e74c3c !important; }
        .choose-type {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 20px 0 32px;
            flex-wrap: wrap;
        }
        .choose-type a {
            flex: 0 1 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            background: #f8f9fa;
            color: #1B56FD !important;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .choose-type a:hover {
            background: #1B56FD;
            color: #ffffff !important;
            transform: translateY(-5px);
            border-color: #1B56FD;
            box-shadow: 0 8px 15px rgba(27,86,253,0.2);
        }
        .choose-type a:active {
            transform: translateY(-2px);
        }
        /* Add icons for each user type */
        .choose-type a::before {
            content: '';
            display: block;
            width: 40px;
            height: 40px;
            margin: 0 auto 10px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }
        .choose-type a[href*="student"]::before {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%231B56FD"><path d="M12 3L1 9l11 6l9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82Z"/></svg>');
        }
        .choose-type a[href*="teacher"]::before {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%231B56FD"><path d="M20 17a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H9.46c.35.61.54 1.29.54 2h10v11h-9v2m4-10v2H9v13H7v-6H5v6H3v-8H1.5V9a2 2 0 0 1 2-2H15Z"/></svg>');
        }
        .choose-type a[href*="admin"]::before {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%231B56FD"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12c5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>');
        }
    </style>
</head>
<body>
    <div class="login-container">
        <?php if ($page == ''): ?>
            <h2>เลือกประเภทผู้ใช้</h2>
            <div class="choose-type">
                <a href="login.php?type=student">นักศึกษา</a>
                <a href="login.php?type=teacher">อาจารย์</a>
                <a href="login.php?type=admin">ผู้ดูแลระบบ</a>
            </div>
        <?php elseif ($page == 'student'): ?>
            <h2>เข้าสู่ระบบนักศึกษา</h2>
            <?php if (!empty($error)) { echo '<div class="error">'.$error.'</div>'; } ?>
            <form action="login.php?type=student" method="post">
                <label for="username">รหัสนักศึกษา</label>
                <input type="text" id="username" name="username" required>
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required>
                <input type="submit" value="เข้าสู่ระบบ">
            </form>
            <div style="text-align: center; font-size: 0.9rem; margin-top: 18px;">
                <p>หากคุณยังไม่มีบัญชีผู้ใช้ กรุณาติดต่อเจ้าหน้าที่</p>
                <p>หรือ <a href="register.php" class="register-link">สมัครสมาชิกที่นี่</a></p>
            </div>
        <?php elseif ($page == 'teacher'): ?>
            <h2>เข้าสู่ระบบอาจารย์</h2>
            <?php if (!empty($error)) { echo '<div class="error">'.$error.'</div>'; } ?>
            <form action="login.php?type=teacher" method="post">
                <label for="username">อีเมล</label>
                <input type="text" id="username" name="username" required>
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required>
                <input type="submit" value="เข้าสู่ระบบ">
            </form>
            <div style="text-align: center; font-size: 0.9rem; margin-top: 18px;">
                <p>หากคุณยังไม่มีบัญชีผู้ใช้ กรุณาติดต่อเจ้าหน้าที่</p>
                <p>หรือ <a href="register.php" class="register-link">สมัครสมาชิกที่นี่</a></p>
            </div>
        <?php elseif ($page == 'admin'): ?>
            <h2>เข้าสู่ระบบผู้ดูแลระบบ</h2>
            <?php if (!empty($error)) { echo '<div class="error">'.$error.'</div>'; } ?>
            <form action="login.php?type=admin" method="post">
                <label for="username">รหัสผู้ดูเเลระบบ</label>
                <input type="text" id="username" name="username" required>
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required>
                <input type="submit" value="เข้าสู่ระบบ">
            </form>
            <div style="text-align: center; font-size: 0.9rem; margin-top: 18px;">
                <p>หากคุณยังไม่มีบัญชีผู้ใช้ กรุณาติดต่อเจ้าหน้าที่</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>