<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../condb.php';
// require_once '../navbar.php';
require_once 'sidebar.php';

if (!isset($_SESSION['teacher_login'])) {
    header('Location: ../../login.php');
    exit();
}

$teacher_id = $_SESSION['teacher_login'];
$groups = [];
try {
    $stmt = $conn->prepare("
        SELECT g.g_id, g.groupname, g.status, p.project_name, p.project_desc,
               (
                   SELECT GROUP_CONCAT(DISTINCT u2.fullname ORDER BY u2.fullname SEPARATOR ', ')
                   FROM users u2
                   WHERE u2.group_id = g.g_id AND u2.level = 2
               ) AS members
        FROM `group` g
        JOIN project p ON p.group1_id = g.g_id
        WHERE g.status = 'มีที่ปรึกษา' AND g.teacher_id = ?
        GROUP BY g.g_id
        ORDER BY g.g_id ASC
    ");
    $stmt->execute([$teacher_id]);
    $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>กลุ่มที่อาจารย์ดูแล</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-content-teacher { margin-left: 220px; transition: margin .2s; }
        @media (max-width: 991.98px) { .main-content-teacher { margin-left: 0; } }
        body { background-color: #f8f9fa; }
        .group-header { background: #3c8dbc; color: #fff; border-radius: 8px; padding: 18px 28px; margin-bottom: 28px; }
    </style>
</head>
<body>
<div class="main-content-teacher">
    <div class="container-fluid py-4">
        <div class="group-header mb-4 d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0"><i class="fas fa-users me-2"></i>กลุ่มที่อาจารย์เป็นที่ปรึกษาแล้ว</h2>
        </div>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>รหัสกลุ่ม</th>
                                <th>ชื่อกลุ่ม</th>
                                <th>ชื่อโครงงาน</th>
                                <th>คำอธิบายโครงงาน</th>
                                <th>สมาชิกกลุ่ม</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($groups)): ?>
                            <?php foreach ($groups as $g): ?>
                            <tr>
                                <td><?= htmlspecialchars($g['g_id']) ?></td>
                                <td><?= htmlspecialchars($g['groupname']) ?></td>
                                <td><?= htmlspecialchars($g['project_name']) ?></td>
                                <td><?= htmlspecialchars($g['project_desc']) ?></td>
                                <td><?= htmlspecialchars($g['members']) ?></td>
                                <td><span class="badge bg-success"><?= htmlspecialchars($g['status']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">ยังไม่มีข้อมูลกลุ่มที่อาจารย์รับเป็นที่ปรึกษา</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>