<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../condb.php';
require_once 'sidebar.php';

if (!isset($_SESSION['admin_login'])) {
    header('Location: ../../login.php');
    exit();
}

$groups = [];
try {
    $stmt = $conn->prepare("
        SELECT g.g_id, g.groupname, g.status, 
               p.project_name, p.project_desc,
               t.fullname AS advisor_name,
               GROUP_CONCAT(u.fullname SEPARATOR ', ') AS members
        FROM `group` g
        LEFT JOIN project p ON p.group1_id = g.g_id
        LEFT JOIN users u ON u.group_id = g.g_id AND u.level = 2
        LEFT JOIN users t ON g.teacher_id = t.user_id
        GROUP BY g.g_id
        ORDER BY g.g_id ASC
    ");
    $stmt->execute();
    $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการกลุ่มโครงงาน (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .main-content-admin { margin-left: 270px; transition: margin .2s; }
        @media (max-width: 991.98px) { .main-content-admin { margin-left: 0; } }
        body { background-color: #f8f9fa; }
        .group-header { background: #3c8dbc; color: #fff; border-radius: 8px; padding: 18px 28px; margin-bottom: 28px; }
    </style>
</head>
<body>
<div class="main-content-admin">
    <div class="container-fluid py-4">
        <div class="group-header mb-4 d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0"><i class="fas fa-users me-2"></i>กลุ่มโครงงานทั้งหมด (สำหรับผู้ดูแลระบบ)</h2>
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
                                <th>อาจารย์ที่ปรึกษา</th>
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
                                <td><?= $g['advisor_name'] ? htmlspecialchars($g['advisor_name']) : '<span class="text-danger">ยังไม่มีอาจารย์</span>' ?></td>
                                <td>
                                    <?php if ($g['status'] === 'มีที่ปรึกษา'): ?>
                                        <span class="badge bg-success"><?= htmlspecialchars($g['status']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($g['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted">ยังไม่มีกลุ่มโครงงานในระบบ</td></tr>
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
