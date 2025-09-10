<?php
session_start();
require_once '../condb.php';
// require_once '../navbar.php';
require_once 'sidebar.php';

if (!isset($_SESSION['teacher_login'])) {
    header('Location: ../../login.php');
    exit();
}

$teacher_id = $_SESSION['teacher_login'];

if (isset($_GET['action'], $_GET['request_id']) && in_array($_GET['action'], ['approve', 'reject'])) {
    $new_status = $_GET['action'] === 'approve' ? 'อนุมัติ' : 'ไม่อนุมัติ';

    $stmt = $conn->prepare("UPDATE advisor_requests SET status = ? WHERE request_id = ?");
    $stmt->execute([$new_status, $_GET['request_id']]);

    $stmt2 = $conn->prepare("SELECT group_id FROM advisor_requests WHERE request_id = ?");
    $stmt2->execute([$_GET['request_id']]);
    $group_id = $stmt2->fetchColumn();

    if ($_GET['action'] === 'approve' && $group_id) {
        $stmt3 = $conn->prepare("UPDATE `group` SET status = 'มีที่ปรึกษา', teacher_id = ? WHERE g_id = ?");
        $stmt3->execute([$teacher_id, $group_id]);
    }

    header("Location: teacher_request_manage.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT ar.request_id, g.groupname, p.project_name, ar.status, ar.request_desc,
           g.g_id, p.pj_id, p.project_file
    FROM advisor_requests ar
    JOIN `group` g ON g.g_id = ar.group_id
    JOIN `project` p ON p.pj_id = ar.pj_id
    WHERE ar.teacher_id = ?
    ORDER BY ar.request_date DESC
");
$stmt->execute([$teacher_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการคำร้อง</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .table thead th { background: #f1f5f9; }
        .request-header { background: #3c8dbc; color: #fff; border-radius: 8px; padding: 18px 28px; margin-bottom: 28px; }
        .main-content-teacher { margin-left: 220px; transition: margin .2s; }
        .action-btns .btn { margin-right: 6px; }
        @media (max-width: 991.98px) { .main-content-teacher { margin-left: 0; } }
        @media (max-width: 600px) { .request-header { padding: 12px 10px; font-size: 1em; } }
        body { background-color: #f8f9fa; }
    </style>
</head>
<body style="background-color: #f8f9fa;">
<div class="main-content-teacher">
    <div class="container-fluid py-4">
        <div class="request-header mb-4 d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0"><i class="fas fa-envelope-open-text me-2"></i>จัดการคำร้อง</h2>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>รหัสกลุ่ม</th>
                                <th>ชื่อกลุ่ม</th>
                                <th>ชื่อโครงงาน</th>
                                <th>คำชี้แจงคำร้อง</th>
                                <th>ไฟล์โครงงาน</th>
                                <th>สมาชิกกลุ่ม</th>
                                <th>สถานะ</th>
                                <th>การดำเนินการ</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($requests)): ?>
                            <?php foreach ($requests as $req): ?>
                            <tr>
                                <td><?= htmlspecialchars($req['g_id']) ?></td>
                                <td><?= htmlspecialchars($req['groupname']) ?></td>
                                <td><?= htmlspecialchars($req['project_name']) ?></td>
                                <td><?= nl2br(htmlspecialchars($req['request_desc'])) ?></td>
                                <td>
                                    <?php
                                    if (!empty($req['project_file'])) {
                                        echo '<a href="/Pro2/' . htmlspecialchars($req['project_file']) . '" target="_blank">' . htmlspecialchars(basename($req['project_file'])) . '</a>';
                                    } else {
                                        echo '<span class="text-muted">ไม่มีไฟล์</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                <?php
                                    $stmtMembers = $conn->prepare("SELECT fullname, student_id FROM users WHERE group_id = ?");
                                    $stmtMembers->execute([$req['g_id']]);
                                    $members = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($members as $mem) {
                                        echo htmlspecialchars($mem['fullname']) . " (" . htmlspecialchars($mem['student_id']) . ")<br>";
                                    }
                                ?>
                                </td>
                                <td>
                                    <?php
                                        if($req['status'] == 'รอดำเนินการ'){
                                            echo '<span class="badge bg-warning">'.$req['status'].'</span>';
                                        } elseif($req['status'] == 'อนุมัติ'){
                                            echo '<span class="badge bg-success">'.$req['status'].'</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">'.$req['status'].'</span>';
                                        }
                                    ?>
                                </td>
                                <td class="action-btns">
                                    <?php if($req['status'] == 'รอดำเนินการ'): ?>
                                    <a href="?action=approve&request_id=<?= $req['request_id'] ?>" class="btn btn-outline-success btn-sm" title="อนุมัติ"><i class="fas fa-check"></i></a>
                                    <a href="?action=reject&request_id=<?= $req['request_id'] ?>" class="btn btn-outline-danger btn-sm" title="ไม่อนุมัติ"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center text-muted">ไม่พบคำร้องที่ส่งถึงคุณ</td></tr>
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
