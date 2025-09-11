<?php
session_start();
require_once '../condb.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    // $expertise  = $_POST['expertise']; // เพิ่มความเชี่ยวชาญอาจารย์
    // $position   = $_POST['position']; // เพิ่มตำแหน่งอาจารย์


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

    // บันทึกลงฐานข้อมูล (level = 3 สำหรับอาจารย์)
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone,  level) 
                            VALUES (?, ?, ?, ?, ?, ?, 3)");
    if ($stmt->execute([$fullname, $email, $phone, $expertise, $position, $profile_img])) {
        echo "<script>alert('เพิ่มอาจารย์เรียบร้อยแล้ว'); window.location='manage_teachers.php';</script>";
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
    <title>เพิ่มอาจารย์</title>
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
            background: #3c8dbc;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.15em;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background: #357ca5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-title">เพิ่มอาจารย์</div>
        <form method="post" enctype="multipart/form-data">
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
            <!-- <div class="form-group">
                <label for="position">ตำแหน่ง</label>
                <input type="text" id="position" name="position" placeholder="เช่น หัวหน้าภาค">
            </div> -->
            <!-- <div class="form-group">
                <label for="expertise">ความเชี่ยวชาญ</label>
                <input type="text" id="expertise" name="expertise" placeholder="เช่น AI, Network, Programming">
            </div> -->
            <!-- <div class="form-group">
                <label for="profile_img">รูปโปรไฟล์</label>
                <input type="file" id="profile_img" name="profile_img" accept="image/*">
            </div> -->
            <input type="submit" value="เพิ่มอาจารย์">
        </form>
    </div>
</body>
</html>
