<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['admin_login'])) {
    header('Location: ../login.php');
    exit();
}

// ดึงข้อมูลโครงงานทั้งหมดของทุกกลุ่ม
$stmt = $conn->query("
    SELECT p.pj_id, p.project_name, p.project_file, p.approve_status, p.doc_type, p.chapter_no,
           g.groupname, u.fullname AS student_name, t.fullname AS teacher_name
    FROM project p
    LEFT JOIN `group` g ON p.group1_id = g.g_id
    LEFT JOIN users u ON g.g_id = u.group_id AND u.level = 2
    LEFT JOIN users t ON g.teacher_id = t.user_id
    ORDER BY p.pj_id DESC
");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ดึง feedback ของแต่ละโครงงาน
$feedbacks = [];
if ($projects) {
    foreach ($projects as $project) {
        $stmt_fb = $conn->prepare("SELECT * FROM project_feedback WHERE pj_id = ? ORDER BY feedback_date DESC");
        $stmt_fb->execute([$project['pj_id']]);
        $feedbacks[$project['pj_id']] = $stmt_fb->fetchAll(PDO::FETCH_ASSOC);
    }
}

// ถ้า admin ส่ง feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_text'])) {
    $pj_id = $_POST['pj_id'];
    $feedback_text = $_POST['feedback_text'];

    // จัดการอัปโหลดไฟล์แนบ
    $feedback_file = null;
    if (!empty($_FILES['feedback_file']['name'])) {
        $target_dir = "../../upload/feedback/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $original_name = basename($_FILES["feedback_file"]["name"]);
        $new_name = time() . "_" . $original_name;
        $target_file = $target_dir . $new_name;
        if (move_uploaded_file($_FILES["feedback_file"]["tmp_name"], $target_file)) {
            $feedback_file = "upload/feedback/" . $new_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO project_feedback (pj_id, feedback_text, feedback_file, feedback_date) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$pj_id, $feedback_text, $feedback_file]);

    echo "<script>alert('บันทึกข้อเสนอแนะเรียบร้อย'); window.location='admin_documents.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการเอกสารโครงงาน - แอดมิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<div class="center-content">
    <div class="custom-content">
        <div class="section-title">
            <i class="fas fa-folder-cog"></i> จัดการเอกสารโครงงาน (แอดมิน)
        </div>

        <?php if ($projects): ?>
            <?php foreach ($projects as $project): ?>
                <div class="card main-card mb-4">
                    <div class="card-body">
                        <div class="mb-2"><b>ชื่อโครงงาน:</b> <?= htmlspecialchars($project['project_name']) ?></div>
                        <div class="mb-2"><b>หัวข้อเอกสาร:</b> <?= htmlspecialchars($project['doc_type']) ?>
                            <?php if ($project['doc_type'] === 'บท' && $project['chapter_no']): ?>
                                (บทที่ <?= $project['chapter_no'] ?>)
                            <?php endif; ?>
                        </div>
                        <div class="mb-2"><b>ชื่อกลุ่ม:</b> <?= htmlspecialchars($project['groupname']) ?></div>
                        <div class="mb-2"><b>นักศึกษา:</b> <?= htmlspecialchars($project['student_name']) ?></div>
                        <div class="mb-2"><b>อาจารย์ที่ปรึกษา:</b> <?= htmlspecialchars($project['teacher_name']) ?></div>
                        <div class="mb-2"><b>ไฟล์โครงงาน:</b>
                            <?php if (!empty($project['project_file'])): ?>
                                <a href="/Pro2/<?= htmlspecialchars($project['project_file']) ?>" target="_blank">
                                    <?= htmlspecialchars(basename($project['project_file'])) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">ไม่มีไฟล์</span>
                            <?php endif; ?>
                        </div>
                        <div class="mb-2"><b>สถานะ:</b>
                            <?php
                            if ($project['approve_status'] == "pass") {
                                echo "<span class='badge bg-success'>ผ่าน</span>";
                            } else if ($project['approve_status'] == "not_pass") {
                                echo "<span class='badge bg-danger'>ไม่ผ่าน</span>";
                            } else {
                                echo "<span class='badge bg-secondary'>รออนุมัติ</span>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <h6>ข้อเสนอแนะ/ไฟล์ตอบกลับ</h6>
                        <?php if (isset($feedbacks[$project['pj_id']]) && count($feedbacks[$project['pj_id']]) > 0): ?>
                            <?php foreach ($feedbacks[$project['pj_id']] as $fb): ?>
                                <div class="feedback-card">
                                    <b>ความคิดเห็น:</b>
                                    <div><?= nl2br(htmlspecialchars($fb['feedback_text'])) ?></div>
                                    <?php if ($fb['feedback_file']): ?>
                                        <div class="mt-2">
                                            <a href="/Pro2/<?= htmlspecialchars($fb['feedback_file']) ?>" target="_blank">
                                                <i class="fas fa-paperclip"></i> ดาวน์โหลดไฟล์แนบ
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="date">วันที่: <?= $fb['feedback_date'] ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted">ยังไม่มีข้อเสนอแนะ</div>
                        <?php endif; ?>

                        <!-- ฟอร์มเพิ่มข้อเสนอแนะ -->
                        <form method="post" enctype="multipart/form-data" class="mt-3">
                            <input type="hidden" name="pj_id" value="<?= $project['pj_id'] ?>">
                            <div class="mb-2">
                                <textarea name="feedback_text" class="form-control" placeholder="เพิ่มข้อเสนอแนะ..." required></textarea>
                            </div>
                            <div class="mb-2">
                                <input type="file" name="feedback_file" class="form-control" accept=".pdf,.docx">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">ส่งข้อเสนอแนะ</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning">ยังไม่มีเอกสารโครงงาน</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
