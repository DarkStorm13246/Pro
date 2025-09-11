<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['admin_login'])) {
    header('Location: ../login.php');
    exit();
}

// รับ user_id ของอาจารย์ที่ต้องการแก้ไข
if (!isset($_GET['user_id'])) {
    header('Location: manage_teachers.php');
    exit();
}
$user_id = $_GET['user_id'];

// ดึงข้อมูลอาจารย์
$stmt = $conn->prepare("SELECT fullname, email, phone, fullname FROM users WHERE user_id = ? AND level = 3");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<script>alert('ไม่พบนักศึกษา'); window.location='manage_teachers.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $position   = $_POST['position'];
    $expertise  = $_POST['expertise'];

    // อัปโหลดรูปโปรไฟล์ถ้ามี
    $profile_img = $user['profile_img'];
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

    // อัปเดตข้อมูล
    $stmt = $conn->prepare("UPDATE users SET fullname=?, email=?, phone=?, profile_img=?, position=?, expertise=? WHERE user_id=? AND level = 3");
    if ($stmt->execute([$fullname, $email, $phone, $profile_img, $position, $expertise, $user_id])) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire({title: 'บันทึกข้อมูลสำเร็จ', icon: 'success'}).then(()=>{window.location='manage_teachers.php';});</script>";
        exit;
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire({title: 'เกิดข้อผิดพลาด', icon: 'error'});</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลอาจารย์</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Kanit', Arial, sans-serif; background: #fff; margin: 0; }
        .main-content { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 18px; box-shadow: 0 2px 10px #0001; padding: 32px 28px 24px 28px; }
        .form-title { text-align: center; color: #000; margin-bottom: 25px; font-size: 1.3em; font-weight: bold; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; border: 1px solid #bfc9d1; border-radius: 5px; }
        input[type="file"] { margin-top: 6px; }
        .save-btn { width: 100%; padding: 12px; background: linear-gradient(90deg, #3c8dbc 60%, #3c8dbc 100%); color: #fff; border: none; border-radius: 6px; font-size: 1.1em; font-weight: bold; cursor: pointer; margin-top: 16px; }
        .save-btn:hover { box-shadow: 0 4px 16px rgba(60,139,188,0.18); transform: translateY(-2px) scale(1.02); }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="form-title">แก้ไขข้อมูลอาจารย์</div>
        <form method="post" enctype="multipart/form-data">
            <input type="file" id="profile_img" name="profile_img" accept="image/*" style="display:none;">

            <div class="form-group">
                <label for="fullname">ชื่อ-นามสกุล</label>
                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">เบอร์โทรศัพท์</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>
            <!-- <div class="form-group">
                <label for="position">ตำแหน่ง</label>
                <input type="text" id="position" name="position" value="<?= htmlspecialchars($user['position']) ?>">
            </div> -->
            <!-- <div class="form-group">
                <label for="expertise">ความเชี่ยวชาญ</label>
                <input type="text" id="expertise" name="expertise" value="<?= htmlspecialchars($user['expertise']) ?>">
            </div> -->

            <button type="button" id="saveBtn" class="save-btn">บันทึก</button>
        </form>
    </div>

    <script>
    const fileInput = document.getElementById('profile_img');
    const saveBtn = document.getElementById('saveBtn');
    const form = document.querySelector('form');

    saveBtn.addEventListener('click', () => {
        Swal.fire({
            title: 'ต้องการบันทึกข้อมูลหรือไม่?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'บันทึก',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => { if (result.isConfirmed) form.submit(); });
    });
    </script>
</body>
</html>
