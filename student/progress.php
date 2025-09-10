<?php
session_start();
require_once '../condb.php';

// เฉพาะนักศึกษาเท่านั้น
if (!isset($_SESSION['user_login'])) {
    header('Location: ../login.php');
    exit;
}
$user_id = $_SESSION['user_login'];

// ดึง group_id ของนักศึกษา
$stmt = $conn->prepare("SELECT group_id FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$group_id = $stmt->fetchColumn();

// ดึงชื่อกลุ่ม
$group_name = '';
if ($group_id) {
    $stmt = $conn->prepare("SELECT groupname FROM `group` WHERE g_id = ?");
    $stmt->execute([$group_id]);
    $group_name = $stmt->fetchColumn();
}

// เอกสาร/หัวข้อที่จะเช็ค
$doc_types = [
    'IT01-แบบขอสอบหัวข้อโครงงาน',
    'IT02-เอกสารอนุมัติหัวข้อโครงงาน',
    'IT03-แบบขอสอบปลายภาค/ใบบันทึกคะแนน',
    'IT05-แบบแสดงหลักฐานการมีส่วนร่วมในโครงงานด้านเทคโนโลยีสารสนเทศ',
    'เล่มโครงงานฉบับสมบูรณ์'
];

// ดึงสถานะโครงงานของกลุ่มนี้ (แต่ละบทจะเป็นไฟล์แยก record ใน project)
$progress = 0;
$status_text = 'ยังไม่มีข้อมูลโครงงาน';
$chapter_status = [];
$docs_status = [];

if ($group_id) {
    // ดึงข้อมูลโครงงานทั้งหมดของกลุ่มนี้
    $stmt2 = $conn->prepare("SELECT project_name, approve_status, doc_type, chapter_no FROM project WHERE group1_id = ?");
    $stmt2->execute([$group_id]);
    $projects = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // สถานะหัวข้อ/เอกสาร IT01-IT05 + เล่มโครงงาน
    foreach ($doc_types as $type) {
        $docs_status[$type] = null;
        foreach ($projects as $row) {
            if ($row['doc_type'] === $type) {
                $docs_status[$type] = $row['approve_status'];
                break;
            }
        }
    }
    // สถานะบทที่ 1-5
    for ($i = 1; $i <= 5; $i++) {
        $chapter_status[$i] = null;
        foreach ($projects as $row) {
            // รองรับ 'pass', 'ผ่าน', 'not_pass', 'ไม่ผ่าน', 'รอตรวจ', 'รอแก้ไข'
            if ($row['doc_type'] === 'บท' && (int)$row['chapter_no'] === $i) {
                $chapter_status[$i] = $row['approve_status'];
                break;
            }
        }
    }
    // คำนวณ progress ตาม logic teacher_documents (ทุกหัวข้อ/เอกสาร+บทที่ผ่าน)
    $approved = 0;
    foreach ($docs_status as $status) {
        if ($status == 'pass' || $status == 'ผ่าน') $approved++;
    }
    for ($i = 1; $i <= 5; $i++) {
        if ($chapter_status[$i] == 'pass' || $chapter_status[$i] == 'ผ่าน') $approved++;
    }
    $total_items = count($doc_types) + 5; // 5 บท
    $progress = $total_items > 0 ? round(100 * $approved / $total_items) : 0;

    if ($progress == 0) {
        $status_text = 'ยังไม่มีหัวข้อ/บทใดผ่าน';
    } elseif ($progress == 100) {
        $status_text = 'ผ่านทุกหัวข้อและบท';
    } else {
        $status_text = "ผ่านแล้ว $approved จาก $total_items รายการ";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ความคืบหน้าโครงงาน</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; }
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
        .main-container {
            max-width: 900px;
            width: 100%;
        }
        .progress-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 36px 48px;
            display: flex;
            align-items: center;
            gap: 40px;
        }
        .progress-info { flex: 1; }
        .progress-info h2 { font-size: 2.2em; color: #000000ff; margin-bottom: 18px; }
        .progress-info h3 { font-size: 1.3em; color: #222; margin-bottom: 10px; }
        .progress-info p { color: #444; font-size: 1.05em; margin-bottom: 0; }
        .chapter-list, .document-list { margin-top: 18px; }
        .chapter-list li, .document-list li { margin-bottom: 7px; font-size: 1.08em; }
        .approved { color: #43a047; font-weight: bold; }
        .pending { color: #888; }
        .notyet { color: #d9534f; }
        .circle-progress {
            width: 170px;
            height: 170px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .circle-progress svg { width: 170px; height: 170px; }
        .circle-progress .percent {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -55%);
            font-size: 2.3em;
            font-weight: bold;
            color: #43a047;
            text-align: center;
        }
        .circle-progress .label {
            position: absolute;
            top: 60%; left: 50%;
            transform: translate(-50%, 0);
            font-size: 1.1em;
            color: #43a047;
            text-align: center;
        }
        @media (max-width: 700px) {
            .center-content { padding: 0 2vw; }
            .progress-card { flex-direction: column; padding: 24px 10px; gap: 20px; }
        }
        .document-list-title {
            margin-top: 14px;
            font-weight: bold;
            color: #222;
            font-size: 1.09em;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="center-content">
        <div class="main-container">
            <div class="progress-card">
                <div class="progress-info">
                    <h2>ความคืบหน้าโครงงานกลุ่ม: <?= htmlspecialchars($group_name) ?></h2>
                    <h3>Project completion</h3>
                    <p>แสดงความคืบหน้าการส่งและตรวจโครงงานของกลุ่มคุณ<br>
                    สถานะล่าสุด: <b><?= htmlspecialchars($status_text) ?></b></p>
                    <div class="document-list-title">เอกสาร/หัวข้อที่ส่ง</div>
                    <ul class="document-list">
                        <?php foreach ($docs_status as $doc => $status): ?>
                            <?php
                            $class = '';
                            $txt = '';
                            switch ($status) {
                                case 'pass': case 'ผ่าน': $class = 'approved'; $txt = 'ผ่านการอนุมัติ'; break;
                                case 'not_pass': case 'ไม่ผ่าน': $class = 'notyet'; $txt = 'ไม่ผ่านการอนุมัติ'; break;
                                case 'pending': $class = 'pending'; $txt = 'รอการอนุมัติ'; break;
                                default: $class = 'notyet'; $txt = 'ยังไม่ได้ส่ง';
                            }
                            ?>
                            <li class="<?= $class ?>"><?= htmlspecialchars($doc) ?> : <?= $txt ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="document-list-title">สถานะบทแต่ละบท</div>
                    <ul class="chapter-list">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php
                            if ($chapter_status[$i] == 'pass' || $chapter_status[$i] == 'ผ่าน') {
                                echo "<li class='approved'>บทที่ $i : ผ่านแล้ว</li>";
                            } elseif ($chapter_status[$i] == 'not_pass' || $chapter_status[$i] == 'ไม่ผ่าน') {
                                echo "<li class='notyet'>บทที่ $i : ไม่ผ่าน</li>";
                            } elseif ($chapter_status[$i] == 'pending' || $chapter_status[$i] == 'รอตรวจ' || $chapter_status[$i] == 'รอแก้ไข') {
                                echo "<li class='pending'>บทที่ $i : " . htmlspecialchars($chapter_status[$i]) . "</li>";
                            } elseif ($chapter_status[$i] !== null) {
                                echo "<li class='notyet'>บทที่ $i : " . htmlspecialchars($chapter_status[$i]) . "</li>";
                            } else {
                                echo "<li class='notyet'>บทที่ $i : ยังไม่ได้ส่ง</li>";
                            }
                            ?>
                        <?php endfor; ?>
                    </ul>
                </div>
                <div class="circle-progress">
                    <svg>
                        <circle cx="85" cy="85" r="75" stroke="#e0e0e0" stroke-width="16" fill="none"/>
                        <circle cx="85" cy="85" r="75" stroke="#43a047" stroke-width="16" fill="none"
                            stroke-dasharray="<?= 2 * M_PI * 75 ?>"
                            stroke-dashoffset="<?= 2 * M_PI * 75 * (1 - $progress / 100) ?>"
                            style="transition: stroke-dashoffset 1s;" />
                    </svg>
                    <div class="percent"><?= $progress ?>%</div>
                    <div class="label">completed</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>