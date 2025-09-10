<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

if (!isset($_SESSION['user_login'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_login'];

// ดึง group_id ของนักศึกษา
$stmt = $conn->prepare("SELECT group_id FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$group_id = $stmt->fetchColumn();

// ดึงชื่อโครงงานหลัก (ชื่อแรกที่ถูกสร้างจากหน้า create_pro.php)
$main_project_name = '';
if ($group_id) {
    $stmt = $conn->prepare("SELECT project_name FROM project WHERE group1_id = ? ORDER BY pj_id ASC LIMIT 1");
    $stmt->execute([$group_id]);
    $main_project_name = $stmt->fetchColumn();
    if ($main_project_name) {
        $main_project_name = preg_replace('/\s*\(บทที่\s*\d+\)/u', '', $main_project_name);
    }
}

// ดึงข้อมูลโครงงานของกลุ่มนี้
$projects = [];
if ($group_id) {
    $stmt = $conn->prepare("
        SELECT p.pj_id, p.project_name, p.project_file, p.approve_status, p.doc_type, p.chapter_no,
               g.groupname, g.teacher_id, t.fullname AS teacher_name
        FROM project p
        LEFT JOIN `group` g ON p.group1_id = g.g_id
        LEFT JOIN users t ON g.teacher_id = t.user_id
        WHERE p.group1_id = ?
        ORDER BY p.pj_id DESC
    ");
    $stmt->execute([$group_id]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ดึง feedback ของแต่ละโครงงาน
$feedbacks = [];
if ($projects) {
    foreach ($projects as $project) {
        $stmt_fb = $conn->prepare("SELECT * FROM project_feedback WHERE pj_id = ? ORDER BY feedback_date DESC");
        $stmt_fb->execute([$project['pj_id']]);
        $feedbacks[$project['pj_id']] = $stmt_fb->fetchAll(PDO::FETCH_ASSOC);
    }
}

// อัปโหลดไฟล์โครงงานแต่ละหัวข้อ/บท
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doc_type'])) {
    $doc_type = $_POST['doc_type'];
    $chapter_no = isset($_POST['chapter_no']) && $_POST['chapter_no'] !== '' ? intval($_POST['chapter_no']) : null;
    $project_name = $main_project_name;
    if ($doc_type === 'บท') {
        $project_name .= " (บทที่ " . $chapter_no . ")";
    } elseif ($doc_type === 'เล่มโครงงานฉบับสมบูรณ์') {
        $project_name .= " (เล่มโครงงานฉบับสมบูรณ์)";
    } else {
        $project_name .= " (" . $doc_type . ")";
    }
    $project_desc = $_POST['project_desc'];

    $target_dir = "../../upload/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_tmp = $_FILES["project_file"]["tmp_name"];
    $original_name = basename($_FILES["project_file"]["name"]);
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'docx'];
    if (!in_array($ext, $allowed)) {
        echo "<script>alert('อนุญาตเฉพาะไฟล์ PDF หรือ DOCX เท่านั้น'); window.location='student_documents.php';</script>";
        exit;
    }
    $new_name = time() . "_" . $original_name;
    $target_file = $target_dir . $new_name;

    if (move_uploaded_file($file_tmp, $target_file)) {
        $db_path = "../upload/" . $new_name;
        $stmt = $conn->prepare("INSERT INTO project (project_name, project_desc, doc_type, chapter_no, project_file, group1_id) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$project_name, $project_desc, $doc_type, $chapter_no, $db_path, $group_id])) {
            echo "<script>alert('ส่งไฟล์สำเร็จ'); window.location='student_documents.php';</script>";
            exit;
        } else {
            echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกฐานข้อมูล'); window.location='student_documents.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('อัปโหลดไฟล์ไม่สำเร็จ'); window.location='student_documents.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โครงงานของฉัน</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
    body { background-color: #f8f9fa; }
    .center-content {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-left: 305px;
    }
    @media (max-width: 1100px) { .center-content { margin-left: 250px; } }
    @media (max-width: 900px) { .center-content { margin-left: 0; } }
    .custom-content { 
        max-width: 900px;
        width: 100%;
    }
    .section-title {
        background: linear-gradient(90deg, #1B56FD);
        color: #fff;
        border-radius: 12px 12px 0 0;
        padding: 14px 24px;
        font-size: 1.3rem;
        font-weight: 600;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .main-card { border-radius: 0 0 14px 14px; border: none; box-shadow: 0 2px 10px 0 #0001; }
    .project-label { font-weight: 600; color: #183153; }
    .badge-status { font-size: 1.08em; vertical-align: middle; }
    .feedback-section-title { font-weight: 700; color: #2a2826; margin-bottom: 12px; letter-spacing: 0.5px; }
    .feedback-card { background: #dcf6fb; border: 1px solid #bfe6ef; border-radius: 10px; padding: 18px 22px 12px 22px; margin-bottom: 16px; box-shadow: 0 1px 3px #0001; }
    .feedback-card .date { text-align: right; color: #888; font-size: 0.98em; }
    .sidebar { z-index: 1000; }
    .upload-form { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px #0001; padding: 24px 28px; margin-bottom: 32px; }
    .upload-form label { font-weight: 500; }
    @media (max-width: 700px) { .center-content { padding: 0 2vw; } }
    @media (max-width: 500px) { .section-title { font-size: 1.05rem; padding: 12px 10px; } }
</style>
    <script>
        function toggleChapterSelect() {
            var docType = document.getElementById('doc_type').value;
            var chapterDiv = document.getElementById('chapter_select_div');
            if (docType === 'บท') {
                chapterDiv.style.display = 'block';
            } else {
                chapterDiv.style.display = 'none';
                document.getElementById('chapter_no').value = '';
            }
        }
    </script>
</head>
<body>
    <div class="center-content">
        <div class="custom-content">
            <div class="section-title">
                <i class="fas fa-folder-open"></i> โครงงานของฉัน
            </div>
            <!-- ฟอร์มอัปโหลด -->
            <div class="upload-form mb-4">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">ชื่อโครงงาน</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($main_project_name) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="doc_type" class="form-label">เลือกหัวข้อหรือบทที่ต้องการส่ง</label>
                        <select id="doc_type" name="doc_type" class="form-select" required onchange="toggleChapterSelect()">
                            <option value="">-- เลือกหัวข้อหรือบทที่ --</option>
                            <option value="IT01-แบบขอสอบหัวข้อโครงงาน">IT01-แบบขอสอบหัวข้อโครงงาน</option>
                            <option value="IT02-เอกสารอนุมัติหัวข้อโครงงาน">IT02-เอกสารอนุมัติหัวข้อโครงงาน</option>
                            <option value="IT03-แบบขอสอบปลายภาค/ใบบันทึกคะแนน">IT03-แบบขอสอบปลายภาค/ใบบันทึกคะแนน</option>
                            <option value="IT05-แบบแสดงหลักฐานการมีส่วนร่วมในโครงงานด้านเทคโนโลยีสารสนเทศ">IT05-แบบแสดงหลักฐานการมีส่วนร่วมในโครงงานด้านเทคโนโลยีสารสนเทศ</option>
                            <option value="เล่มโครงงานฉบับสมบูรณ์">เล่มโครงงานฉบับสมบูรณ์</option>
                            <option value="บท">บทของโครงงาน</option>
                        </select>
                    </div>
                    <div class="mb-3" id="chapter_select_div" style="display:none;">
                        <label for="chapter_no" class="form-label">เลือกบทที่</label>
                        <select id="chapter_no" name="chapter_no" class="form-select">
                            <option value="">-- เลือกบทที่ --</option>
                            <option value="1">บทที่ 1</option>
                            <option value="2">บทที่ 2</option>
                            <option value="3">บทที่ 3</option>
                            <option value="4">บทที่ 4</option>
                            <option value="5">บทที่ 5</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="project_file" class="form-label">ไฟล์โครงงาน</label>
                        <input type="file" name="project_file" id="project_file" class="form-control" accept=".pdf,.docx" required>
                    </div>
                    <div class="mb-3">
                        <label for="project_desc" class="form-label">คำชี้แจง</label>
                        <textarea id="project_desc" name="project_desc" class="form-control" placeholder="กรอกคำชี้แจงเกี่ยวกับโครงงาน" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">ส่งไฟล์โครงงาน</button>
                </form>
            </div>
            <!-- แสดงรายการไฟล์ที่ส่ง -->
            <?php if ($projects): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="card main-card mb-4">
                        <div class="card-body">
                            <div class="mb-2"><span class="project-label">ชื่อโครงงาน:</span> <?= htmlspecialchars($project['project_name']) ?></div>
                            <div class="mb-2"><span class="project-label">หัวข้อ/ประเภทเอกสาร:</span>
                                <?= htmlspecialchars($project['doc_type']) ?>
                                <?php if ($project['doc_type'] === 'บท' && $project['chapter_no']): ?>
                                    (บทที่ <?= $project['chapter_no'] ?>)
                                <?php endif; ?>
                            </div>
                            <div class="mb-2"><span class="project-label">ชื่อกลุ่ม:</span> <?= htmlspecialchars($project['groupname']) ?></div>
                            <div class="mb-2"><span class="project-label">อาจารย์ที่ปรึกษา:</span> <?= htmlspecialchars($project['teacher_name']) ?></div>
                            <div class="mb-2">
                                <span class="project-label">ไฟล์โครงงาน:</span>
                                <?php if (!empty($project['project_file'])): ?>
                                    <a href="/Pro2/<?= htmlspecialchars($project['project_file']) ?>" target="_blank">
                                        <?= htmlspecialchars(basename($project['project_file'])) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">ไม่มีไฟล์</span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="project-label">สถานะการอนุมัติโครงงาน:</span>
                                <?php
                                    if ($project['approve_status'] == "pass") {
                                        echo "<span class='badge bg-success badge-status'>ผ่าน</span>";
                                    } else if ($project['approve_status'] == "not_pass") {
                                        echo "<span class='badge bg-danger badge-status'>ไม่ผ่าน</span>";
                                    } else {
                                        echo "<span class='badge bg-secondary badge-status'>รออนุมัติ</span>";
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="feedback-section-title">ข้อเสนอแนะ/ไฟล์ตอบกลับจากอาจารย์</div>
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
                                <div class="text-muted text-center mb-4">ยังไม่มีข้อเสนอแนะหรือไฟล์ตอบกลับ</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning text-center mb-0">คุณยังไม่มีโครงงาน หรือกลุ่มที่รับอาจารย์ที่ปรึกษาแล้ว</div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>