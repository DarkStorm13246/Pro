<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['admin_login'])) {
    header('Location: ../../login.php');
    exit();
}

$admin_id = $_SESSION['admin_login'];

// --- อนุมัติ/ไม่อนุมัติโครงงาน ---
if (isset($_GET['action'], $_GET['pj_id']) && in_array($_GET['action'], ['approve', 'reject'])) {
    $new_status = $_GET['action'] === 'approve' ? 'pass' : 'not_pass';
    try {
        $stmt = $conn->prepare("UPDATE project SET approve_status = ? WHERE pj_id = ?");
        $stmt->execute([$new_status, $_GET['pj_id']]);
        echo "<script>alert('อัปเดตสถานะโครงงานสำเร็จ');window.location='admin_documents.php';</script>";
        exit;
    } catch (PDOException $e) {
        $error_message = 'เกิดข้อผิดพลาดในการอัปเดตสถานะ: ' . $e->getMessage();
    }
}

// --- บันทึกความคิดเห็นและไฟล์ตอบกลับ ---
if (isset($_POST['send_feedback'])) {
    $pj_id = $_POST['pj_id'];
    $feedback_text = $_POST['feedback_text'];
    $feedback_file = null;

    if (!empty($_FILES['feedback_file']['name'])) {
        $target_dir = "../../upload/feedback_files/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $filename = uniqid() . "_" . basename($_FILES["feedback_file"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["feedback_file"]["tmp_name"], $target_file)) {
            $feedback_file = "upload/feedback_files/" . $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO project_feedback (pj_id, sender_role, feedback_text, feedback_file) 
                            VALUES (?, 'admin', ?, ?)");
    $stmt->execute([$pj_id, $feedback_text, $feedback_file]);
    echo "<script>alert('ส่งความคิดเห็นสำเร็จ');location.href=location.href;</script>";
    exit;
}

$projects = [];
try {
    $stmt = $conn->prepare("
        SELECT p.pj_id, p.project_name, g.groupname, p.project_file, p.approve_status
        FROM project p
        LEFT JOIN `group` g ON p.group1_id = g.g_id
        WHERE g.status = 'มีที่ปรึกษา'
        ORDER BY g.g_id ASC
    ");
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในการดึงข้อมูลโครงงาน: ' . $e->getMessage();
}

// -- อัปเดตสถานะ ---
if (isset($_POST['ajax_approve'])) {
    $pj_id = $_POST['pj_id'];
    $status = $_POST['status'];
    try {
        $stmt = $conn->prepare("UPDATE project SET approve_status = ? WHERE pj_id = ?");
        $stmt->execute([$status, $pj_id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการโครงงาน (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="main-content-teacher">
<div class="container-fluid py-4">
    <div class="project-header mb-4 d-flex align-items-center justify-content-between">
        <h2 class="h5 mb-0"><i class="fas fa-folder-open me-2"></i>จัดการโครงงาน (Admin)</h2>
    </div>

    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ชื่อโครงงาน</th>
                            <th>กลุ่ม</th>
                            <th>ไฟล์</th>
                            <th>สถานะ</th>
                            <th>การอนุมัติ</th>
                            <th>ความคิดเห็น</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($projects)): ?>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><?= htmlspecialchars($project['project_name']) ?></td>
                                    <td><?= htmlspecialchars($project['groupname']) ?></td>
                                    <td>
                                        <?php if ($project['project_file']): ?>
                                            <a href="/Pro2/<?= htmlspecialchars($project['project_file']) ?>" target="_blank">
                                                <?= basename($project['project_file']) ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">ไม่มีไฟล์</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($project['approve_status'] == "pass") {
                                            echo "<span class='badge bg-success'>ผ่าน</span>";
                                        } else if ($project['approve_status'] == "not_pass") {
                                            echo "<span class='badge bg-danger'>ไม่ผ่าน</span>";
                                        } else {
                                            echo "<span class='badge bg-secondary'>รออนุมัติ</span>";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="?action=approve&pj_id=<?= $project['pj_id'] ?>" class="btn btn-success btn-sm">อนุมัติ</a>
                                        <a href="?action=reject&pj_id=<?= $project['pj_id'] ?>" class="btn btn-danger btn-sm">ไม่อนุมัติ</a>
                                    </td>
                                    <td>
                                        <form method="post" enctype="multipart/form-data" class="d-flex gap-2">
                                            <input type="hidden" name="pj_id" value="<?= $project['pj_id'] ?>">
                                            <input type="text" name="feedback_text" class="form-control form-control-sm" placeholder="พิมพ์ความคิดเห็น...">
                                            <input type="file" name="feedback_file" class="form-control form-control-sm">
                                            <button type="submit" name="send_feedback" class="btn btn-primary btn-sm">ส่ง</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">ไม่มีโครงงาน</td></tr>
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
