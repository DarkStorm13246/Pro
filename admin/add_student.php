<?php
session_start();
require_once '../condb.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $class      = $_POST['class'];

    // จัดการอัปโหลดรูป
    $profile_img = null;
    if (!empty($_FILES['profile_img']['name'])) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $img_name = time() . "_" . basename($_FILES["profile_img"]["name"]);
        $target_file = $target_dir . $img_name;

        if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
            $profile_img = $target_file;
        }
    }

    // บันทึกลงฐานข้อมูล
    $stmt = $conn->prepare("INSERT INTO users (student_id, fullname, email, phone, class, profile_img, level) VALUES (?, ?, ?, ?, ?, ?, 1)");
    if ($stmt->execute([$student_id, $fullname, $email, $phone, $class, $profile_img])) {
        echo "<script>alert('เพิ่มนักศึกษาเรียบร้อยแล้ว'); window.location='manage_students.php';</script>";
        exit;
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');</script>";
    }
}
require_once 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มนักศึกษา</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e6e9e6ff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 420px;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
            padding: 40px 35px 35px 35px;
        }
        .form-title {
            text-align: center;
            color: #3c8dbc;
            margin-bottom: 25px;
            font-size: 1.7em;
            letter-spacing: 1px;
        }
        .form-group { margin-bottom: 20px; width: 100%; }
        label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #bfc9d1;
            border-radius: 5px;
            font-size: 1em;
        }
        input[type="file"] {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #bfc9d1;
            font-size: 1em;
            background: #f8fafc;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #59CE8F;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.15em;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background: #4ac780;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-title">เพิ่มนักศึกษา</div>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="student_id">รหัสนักศึกษา</label>
                <input type="text" id="student_id" name="student_id" placeholder="กรอกรหัสนักศึกษา" required>
            </div>
            <div class="form-group">
                <label for="fullname">ชื่อ-นามสกุล</label>
                <input type="text" id="fullname" name="fullname" placeholder="กรอกชื่อ-นามสกุล" required>
            </div>
            <div class="form-group">
                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="กรอกอีเมล" required>
            </div>
            <div class="form-group">
                <label for="phone">เบอร์โทรศัพท์</label>
                <input type="text" id="phone" name="phone" placeholder="กรอกเบอร์โทร">
            </div>
            <div class="form-group">
                <label for="class">ชั้นปี</label>
                <input type="text" id="class" name="class" placeholder="เช่น ปี 3">
            </div>
            <!-- <div class="form-group">
                <label for="profile_img">รูปโปรไฟล์</label>
                <input type="file" id="profile_img" name="profile_img" accept="image/*">
            </div> -->
            <input type="submit" value="เพิ่มนักศึกษา">
        </form>
    </div>
</body>
</html>
