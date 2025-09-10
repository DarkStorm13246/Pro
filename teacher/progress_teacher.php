<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

if (!isset($_SESSION['teacher_login'])) {
    header('Location: ../login.php');
    exit;
}
$teacher_id = $_SESSION['teacher_login'];

// --- ดึงกลุ่มที่อาจารย์ดูแลและทุกกลุ่ม ---
$stmt1 = $conn->prepare("SELECT g.g_id, g.groupname, p.project_name 
                         FROM project_01.`group` g
                         LEFT JOIN project_01.project p ON g.g_id = p.group1_id
                         WHERE g.teacher_id = ?
                         GROUP BY g.g_id");
$stmt1->execute([$teacher_id]);
$my_groups = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->prepare("SELECT g.g_id, g.groupname, p.project_name, g.teacher_id
                         FROM project_01.`group` g
                         LEFT JOIN project_01.project p ON g.g_id = p.group1_id
                         GROUP BY g.g_id");
$stmt2->execute();
$all_groups = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// --- เอกสาร/หัวข้อที่จะเช็ค ---
$doc_types = [
    'IT01-แบบขอสอบหัวข้อโครงงาน',
    'IT02-เอกสารอนุมัติหัวข้อโครงงาน',
    'IT03-แบบขอสอบปลายภาค/ใบบันทึกคะแนน',
    'IT05-แบบแสดงหลักฐานการมีส่วนร่วมในโครงงานด้านเทคโนโลยีสารสนเทศ',
    'เล่มโครงงานฉบับสมบูรณ์'
];

// --- ฟังก์ชันดึงสถานะเอกสาร/หัวข้อและคำนวณเปอเซ็นต์ ---
function getGroupDocumentsAndProgress($conn, $group_id, $doc_types) {
    // ดึงข้อมูล project ทั้งหมดของกลุ่ม
    $stmt = $conn->prepare("SELECT doc_type, approve_status, chapter_no FROM project_01.project WHERE group1_id = ?");
    $stmt->execute([$group_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $docs_status = [];
    $chapter_status = [];
    $total_items = count($doc_types) + 5; // 5 บท

    // เอกสาร IT01-IT05, เล่มโครงงาน
    foreach ($doc_types as $type) {
        $status = null;
        foreach ($rows as $row) {
            if ($row['doc_type'] == $type) {
                $status = $row['approve_status'];
                break;
            }
        }
        $docs_status[$type] = $status;
    }

    // สถานะบทที่ 1-5
    $approved_chapters = 0;
    for ($i = 1; $i <= 5; $i++) {
        $status = null;
        foreach ($rows as $row) {
            if ($row['doc_type'] == 'บท' && (int)$row['chapter_no'] === $i) {
                $status = $row['approve_status'];
                break;
            }
        }
        $chapter_status[$i] = $status;
        if ($status === 'pass') $approved_chapters++;
    }

    // คำนวณเปอร์เซ็นต์: นับทุกหัวข้อและบทที่อนุมัติ
    $approved_docs = 0;
    foreach ($docs_status as $status) {
        if ($status === 'pass') $approved_docs++;
    }
    $progress = round(100 * ($approved_docs + $approved_chapters) / $total_items);

    // สถานะล่าสุด
    $latest_passed_chapter = null;
    for ($i = 5; $i >= 1; $i--) {
        if ($chapter_status[$i] === 'pass') {
            $latest_passed_chapter = $i;
            break;
        }
    }
    $status_text = $latest_passed_chapter ? "บทที่ $latest_passed_chapter : pass" : 'ยังไม่มีบทใดผ่าน';

    return [$docs_status, $chapter_status, $progress, $status_text];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ความคืบหน้านักศึกษา (อาจารย์)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; }
        .main-container { max-width: 1200px; margin: 40px auto; margin-left: 270px; }
        .tab-btns { margin-bottom: 30px; }
        .tab-btn {
            display: inline-block;
            background: #fff;
            color: #1a2340;
            border: 2px solid #1a2340;
            border-radius: 7px 7px 0 0;
            padding: 10px 35px;
            margin-right: 5px;
            font-size: 1.1em;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.15s, color 0.15s;
        }
        .tab-btn.active, .tab-btn:hover {
            background: #1a2340;
            color: #fff;
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .section-title { font-size: 1.6em; margin-top: 10px; color: #1a2340; }
        .group-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 24px 32px; display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px;}
        .group-info { flex: 1; }
        .group-info h2 { font-size: 1.8em; color: #1a2340; margin-bottom: 7px; font-weight: bold; }
        .group-info .groupname { font-size: 1.05em; color: #555; margin-bottom: 8px; }
        .group-info p { color: #444; font-size: 1.05em; margin-bottom: 0; }
        .chapter-list, .document-list { margin-top: 12px; }
        .chapter-list li, .document-list li { margin-bottom: 6px; font-size: 1em; }
        .approved { color: #28a745 !important; font-weight: bold; }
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
        .circle-progress svg {
            width: 170px;
            height: 170px;
            display: block;
        }
        .circle-progress svg circle:nth-child(1) {
            stroke: #e0e0e0;
            stroke-width: 15;
        }
        .circle-progress svg circle:nth-child(2) {
            stroke: #28a745;
            stroke-width: 15;
            transition: stroke-dashoffset 1s;
        }
        .circle-progress .percent {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -55%);
            font-size: 2.3em;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            width: 100%;
            line-height: 1.2;
        }
        .circle-progress .label {
            position: absolute;
            top: 63%;
            left: 50%;
            transform: translate(-50%, 0);
            font-size: 1.1em;
            color: #28a745;
            width: 100%;
            text-align: center;
        }
        .document-list-title {
            margin-top: 16px;
            font-weight: bold;
            color: #1a2340;
            font-size: 1.12em;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-container">
        <div class="tab-btns">
            <button class="tab-btn active" onclick="showTab('my-advisor')">กลุ่มที่คุณเป็นที่ปรึกษา</button>
            <button class="tab-btn" onclick="showTab('all-group')">ทุกกลุ่ม</button>
        </div>
        <!-- กลุ่มที่ปรึกษา -->
        <div id="tab-my-advisor" class="tab-content active">
            <div class="section-title">กลุ่มที่คุณเป็นที่ปรึกษา</div>
            <?php if (count($my_groups) > 0): ?>
                <?php foreach ($my_groups as $g): ?>
                    <?php
                    list($docs_status, $chapter_status, $progress, $status_text) = getGroupDocumentsAndProgress($conn, $g['g_id'], $doc_types);
                    ?>
                    <div class="group-card">
                        <div class="group-info">
                            <h2><?= htmlspecialchars($g['project_name'] ?? 'ยังไม่มีชื่อโครงงาน') ?></h2>
                            <div class="groupname">กลุ่ม: <?= htmlspecialchars($g['groupname']) ?></div>
                            <p class="status-text">สถานะล่าสุด: <b><?= htmlspecialchars($status_text) ?></b></p>
                            <!-- สถานะบท -->
                            <ul class="chapter-list">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php
                                    $class = '';
                                    $status_text_chap = '';
                                    switch ($chapter_status[$i]) {
                                        case 'pass': $class = 'approved'; $status_text_chap = 'ผ่านการอนุมัติ'; break;
                                        case 'not_pass': $class = 'notyet'; $status_text_chap = 'ไม่ผ่านการอนุมัติ'; break;
                                        case 'pending': $class = 'pending'; $status_text_chap = 'รอการอนุมัติ'; break;
                                        default: $class = 'notyet'; $status_text_chap = 'ยังไม่ได้ส่ง';
                                    }
                                    ?>
                                    <li class="<?= $class ?>">บทที่ <?= $i ?>: <?= $status_text_chap ?></li>
                                <?php endfor; ?>
                            </ul>
                            <!-- สถานะไฟล์ IT01-IT05 และเล่มโครงงาน -->
                            <div class="document-list-title">เอกสาร/หัวข้อที่ส่งในกลุ่มนี้</div>
                            <ul class="document-list">
                                <?php foreach ($docs_status as $doc => $status): ?>
                                    <?php
                                    $class = '';
                                    $txt = '';
                                    switch ($status) {
                                        case 'pass': $class = 'approved'; $txt = 'ผ่านการอนุมัติ'; break;
                                        case 'not_pass': $class = 'notyet'; $txt = 'ไม่ผ่านการอนุมัติ'; break;
                                        case 'pending': $class = 'pending'; $txt = 'รอการอนุมัติ'; break;
                                        default: $class = 'notyet'; $txt = 'ยังไม่ได้ส่ง';
                                    }
                                    ?>
                                    <li class="<?= $class ?>"><?= htmlspecialchars($doc) ?> : <?= $txt ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="circle-progress">
                            <svg>
                                <circle cx="85" cy="85" r="70" fill="none"/>
                                <circle cx="85" cy="85" r="70" fill="none"
                                    stroke-dasharray="<?= 2 * M_PI * 70 ?>"
                                    stroke-dashoffset="<?= 2 * M_PI * 70 * (1 - $progress / 100) ?>" />
                            </svg>
                            <div class="percent"><?= $progress ?>%</div>
                            <div class="label">completed</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>ยังไม่มีกลุ่มที่คุณดูแล</p>
            <?php endif; ?>
        </div>
        <!-- ทุกกลุ่ม -->
        <div id="tab-all-group" class="tab-content">
            <div class="section-title">ความคืบหน้าของทุกกลุ่ม</div>
            <?php if (count($all_groups) > 0): ?>
                <?php foreach ($all_groups as $g): ?>
                    <?php
                    list($docs_status, $chapter_status, $progress, $status_text) = getGroupDocumentsAndProgress($conn, $g['g_id'], $doc_types);
                    ?>
                    <div class="group-card">
                        <div class="group-info">
                            <h2><?= htmlspecialchars($g['project_name'] ?? 'ยังไม่มีชื่อโครงงาน') ?></h2>
                            <div class="groupname">กลุ่ม: <?= htmlspecialchars($g['groupname']) ?></div>
                            <p class="status-text">สถานะล่าสุด: <b><?= htmlspecialchars($status_text) ?></b></p>
                            <!-- สถานะบท -->
                            <ul class="chapter-list">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php
                                    $class = '';
                                    $status_text_chap = '';
                                    switch ($chapter_status[$i]) {
                                        case 'pass': $class = 'approved'; $status_text_chap = 'ผ่านการอนุมัติ'; break;
                                        case 'not_pass': $class = 'notyet'; $status_text_chap = 'ไม่ผ่านการอนุมัติ'; break;
                                        case 'pending': $class = 'pending'; $status_text_chap = 'รอการอนุมัติ'; break;
                                        default: $class = 'notyet'; $status_text_chap = 'ยังไม่ได้ส่ง';
                                    }
                                    ?>
                                    <li class="<?= $class ?>">บทที่ <?= $i ?>: <?= $status_text_chap ?></li>
                                <?php endfor; ?>
                            </ul>
                            <!-- สถานะไฟล์ IT01-IT05 และเล่มโครงงาน -->
                            <div class="document-list-title">เอกสาร/หัวข้อที่ส่งในกลุ่มนี้</div>
                            <ul class="document-list">
                                <?php foreach ($docs_status as $doc => $status): ?>
                                    <?php
                                    $class = '';
                                    $txt = '';
                                    switch ($status) {
                                        case 'pass': $class = 'approved'; $txt = 'ผ่านการอนุมัติ'; break;
                                        case 'not_pass': $class = 'notyet'; $txt = 'ไม่ผ่านการอนุมัติ'; break;
                                        case 'pending': $class = 'pending'; $txt = 'รอการอนุมัติ'; break;
                                        default: $class = 'notyet'; $txt = 'ยังไม่ได้ส่ง';
                                    }
                                    ?>
                                    <li class="<?= $class ?>"><?= htmlspecialchars($doc) ?> : <?= $txt ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="circle-progress">
                            <svg>
                                <circle cx="85" cy="85" r="70" fill="none"/>
                                <circle cx="85" cy="85" r="70" fill="none"
                                    stroke-dasharray="<?= 2 * M_PI * 70 ?>"
                                    stroke-dashoffset="<?= 2 * M_PI * 70 * (1 - $progress / 100) ?>" />
                            </svg>
                            <div class="percent"><?= $progress ?>%</div>
                            <div class="label">completed</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>ยังไม่มีกลุ่มในระบบ</p>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function showTab(tab) {
            document.getElementById('tab-my-advisor').classList.remove('active');
            document.getElementById('tab-all-group').classList.remove('active');
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            if(tab === 'my-advisor') {
                document.getElementById('tab-my-advisor').classList.add('active');
                document.querySelectorAll('.tab-btn')[0].classList.add('active');
            } else {
                document.getElementById('tab-all-group').classList.add('active');
                document.querySelectorAll('.tab-btn')[1].classList.add('active');
            }
        }
    </script>
</body>
</html>