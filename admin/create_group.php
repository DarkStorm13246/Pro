<?php
session_start();
require_once '../condb.php';

// ตรวจสอบสิทธิ์แอดมิน
if (!isset($_SESSION['admin_login'])) {
    header('Location: ../login.php');
    exit();
}

$error = '';
$success = '';

$stmt = $conn->prepare("
    SELECT g.group_id, g.groupname, g.`create`, g.status, u.fullname, u.student_id 
    FROM `group` g 
    LEFT JOIN users u ON g.group_id = u.group_id 
    ORDER BY g.group_id ASC
");
$stmt->execute();
$groups_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// จัดให้อยู่ในรูปแบบ group -> members
$groups = [];
foreach ($groups_data as $row) {
    $gid = $row['group_id'];
    if (!isset($groups[$gid])) {
        $groups[$gid] = [
            'groupname' => $row['groupname'],
            'create' => $row['create'],
            'status' => $row['status'],
            'members' => []
        ];
    }
    if ($row['fullname']) {
        $groups[$gid]['members'][] = [
            'fullname' => $row['fullname'],
            'student_id' => $row['student_id']
        ];
    }
}

$stmt = $conn->prepare("SELECT user_id, fullname, student_id FROM users WHERE level = 2 AND (group_id IS NULL OR group_id = '')");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// สร้างกลุ่มใหม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $groupname = trim($_POST['groupname']);
    $members = isset($_POST['members']) ? $_POST['members'] : [];
    if (empty($groupname)) {
        $error = 'กรุณากรอกชื่อกลุ่ม';
    } elseif (count($members) < 1 || count($members) > 4) {
        $error = 'เลือกสมาชิกได้ 1-4 คน';
    } else {
        try {
            $conn->beginTransaction();
            $stmt = $conn->prepare("INSERT INTO `group` (groupname, `create`, status) VALUES (:groupname, :created, 'active')");
            $stmt->execute([
                ':groupname' => $groupname,
                ':created' => date('Y-m-d')
            ]);
            $g_id = $conn->lastInsertId();
            $stmt = $conn->prepare("UPDATE users SET group_id = :g_id WHERE user_id = :user_id");
            foreach ($members as $uid) {
                $stmt->execute([':g_id' => $g_id, ':user_id' => $uid]);
            }
            $conn->commit();
            $success = 'สร้างกลุ่มสำเร็จ!';
            header("Refresh:0"); // รีเฟรชหน้าเพื่อโหลดข้อมูลใหม่
        } catch (Exception $e) {
            $conn->rollBack();
            $error = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
        }
    }
}
?>
<?php require_once 'sidebar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการกลุ่ม (แอดมิน)</title>
    <link rel="stylesheet" href="../../style/css/style.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Arial, sans-serif; }
        .main-content { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); padding: 30px; }
        h1 { color: #3c8dbc; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label { font-weight: bold; }
        input[type="text"] { width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .member-list label { display: block; margin-bottom: 6px; background: #f7fafd; padding: 8px; border-radius: 5px; cursor: pointer; }
        .btn { background: #3c8dbc; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #357ca5; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-danger { background: #ffe6e6; color: #a00; }
        .alert-success { background: #e6ffe6; color: #0a0; }
        .group-box { border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fafafa; }
        .group-box h3 { margin: 0 0 10px; color: #2563eb; }
        ul { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>
    <div class="main-content">
        <h1>จัดการกลุ่ม (แอดมิน)</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <!-- ฟอร์มสร้างกลุ่มใหม่ -->
        <form method="post">
            <div class="form-group">
                <label for="groupname">ชื่อกลุ่ม</label>
                <input type="text" name="groupname" id="groupname" required>
            </div>
            <div class="form-group">
                <label>เลือกสมาชิก (สูงสุด 4 คน)</label>
                <div class="member-list">
                    <?php foreach ($students as $stu): ?>
                        <label>
                            <input type="checkbox" name="members[]" value="<?= $stu['user_id'] ?>">
                            <?= htmlspecialchars($stu['fullname']) ?> (<?= htmlspecialchars($stu['student_id']) ?>)
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="submit" class="btn">สร้างกลุ่ม</button>
        </form>

        <hr style="margin:30px 0;">

        <!-- แสดงกลุ่มที่มีอยู่แล้ว -->
        <h2 style="color:#3c8dbc;">รายชื่อกลุ่มที่มีอยู่</h2>
        <?php foreach ($groups as $gid => $g): ?>
            <div class="group-box">
                <h3><?= htmlspecialchars($g['groupname']) ?> <small>(สร้างเมื่อ <?= $g['create'] ?>)</small></h3>
                <p><strong>สถานะ:</strong> <?= htmlspecialchars($g['status']) ?></p>
                <p><strong>สมาชิก:</strong></p>
                <ul>
                    <?php if (count($g['members']) > 0): ?>
                        <?php foreach ($g['members'] as $m): ?>
                            <li><?= htmlspecialchars($m['fullname']) ?> (<?= htmlspecialchars($m['student_id']) ?>)</li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><em>ยังไม่มีสมาชิก</em></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
