<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

// ตรวจสอบ session นักศึกษา
if (!isset($_SESSION['user_login'])) {
    header('Location: ../login.php');
    exit();
}
$user_id = $_SESSION['user_login'];

// ดึง group_id ของนักศึกษา
$stmt = $conn->prepare("SELECT group_id FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$group_id = $stmt->fetchColumn();

// ดึงชื่ออาจารย์ที่ปรึกษาและชื่อโครงงานหลัก
$advisor_name = '';
$main_project_name = '';
if ($group_id) {
    // ดึงชื่ออาจารย์ที่ปรึกษา
    $stmt = $conn->prepare("SELECT u.fullname FROM `group` g LEFT JOIN users u ON g.teacher_id = u.user_id WHERE g.g_id = ?");
    $stmt->execute([$group_id]);
    $advisor_name = $stmt->fetchColumn();

    // ดึงชื่อโครงงานหลัก (ชื่อแรก)
    $stmt = $conn->prepare("SELECT project_name FROM project WHERE group1_id = ? ORDER BY pj_id ASC LIMIT 1");
    $stmt->execute([$group_id]);
    $main_project_name = $stmt->fetchColumn();
    if ($main_project_name) {
        $main_project_name = preg_replace('/\s*\(บทที่\s*\d+\)/u', '', $main_project_name);
    }
}

// ดึงไฟล์ที่ส่งและหัวข้อ/บทที่ส่งไปแล้ว
$projects = [];
if ($group_id) {
    $stmt = $conn->prepare("
        SELECT pj_id, project_name, doc_type, chapter_no
        FROM project
        WHERE group1_id = ?
        ORDER BY pj_id DESC
    ");
    $stmt->execute([$group_id]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
$file_count = count($projects);

// สร้างรายการหัวข้อ/บทที่ส่งแล้ว
$sent_list = [];
foreach ($projects as $p) {
    if ($p['doc_type'] === 'บท' && $p['chapter_no']) {
        $sent_list[] = "บทที่ " . $p['chapter_no'];
    } else {
        $sent_list[] = $p['doc_type'];
    }
}

// ดึงข้อมูลกำหนดการ (เฉพาะที่ยังไม่เลยวัน)
$calendar_events = [];
$stmt = $conn->prepare("
    SELECT 
        text, 
        DATE_FORMAT(date, '%d/%m/%Y') AS formatted_date, 
        DATE_FORMAT(time, '%H:%i') AS formatted_time
    FROM calendar
    WHERE date >= CURDATE()
    ORDER BY date ASC, time ASC
");
$stmt->execute();
$calendar_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e6e9e6ff;
            margin: 0;
        }
        .main-content {
            margin-left: 270px; /* sidebar width */
            min-height: 100vh;
            background: #fff;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .dashboard-container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 32px 0 32px;
        }
        @media (max-width: 900px) {
            .main-content { margin-left: 0; }
            .dashboard-container { padding: 32px 6vw 0 6vw; }
        }
        h1 {
            color: #213e70;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 2em;
            text-align: left;
        }
        p.intro {
            color: #555;
            margin-bottom: 28px;
            font-size: 1.1em;
            text-align: left;
        }
        .stat-card {
            background: linear-gradient(120deg,#e5f0ff 80%,#faf7f7 100%);
            border-radius: 10px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06);
            padding: 18px 20px;
            width: 100%;
            text-align: left;
            margin-bottom: 28px;
            border: 1.5px solid #e3e3e3;
            font-size: 1.1em;
        }
        .stat-card .icon {
            font-size: 1.4em;
            color: #2778c4;
            margin-right: 8px;
        }
        .sent-list {
            margin-top: 6px;
            padding-left: 18px;
        }
        .sent-list li {
            font-size: 1em;
            color: #213e70;
            margin-bottom: 6px;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="dashboard-container">
            <h1>แดชบอร์ดนักศึกษา</h1>
            <p class="intro">ยินดีต้อนรับเข้าสู่ระบบนักศึกษา<br>ดูข้อมูลโครงงาน อาจารย์ที่ปรึกษา และข่าวสารได้ที่นี่</p>
            
            <!-- กำหนดการ -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="fa fa-bullhorn"></i> กำหนดการทั้งหมด</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>วันที่</th>
                                    <th>รายละเอียด</th>
                                    <th>เวลาที่บันทึก</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($calendar_events)): ?>
                                    <?php foreach ($calendar_events as $event): ?>
                                        <tr>
                                            <td><?php echo $event['formatted_date']; ?></td>
                                            <td><?php echo htmlspecialchars($event['text']); ?></td>
                                            <td><?php echo $event['formatted_time']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-danger">ไม่มีกำหนดการ</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- อาจารย์และโครงงาน -->
            <div class="stat-card">
                <p><i class="fa fa-user icon"></i> อาจารย์ที่ปรึกษา : 
                    <?= $advisor_name ? htmlspecialchars($advisor_name) : "<span class='text-danger'>ยังไม่มีข้อมูล</span>" ?>
                </p>
                <p><i class="fa fa-book icon"></i> โครงงานหลัก : 
                    <?= $main_project_name ? htmlspecialchars($main_project_name) : "<span class='text-danger'>ยังไม่มีข้อมูล</span>" ?>
                </p>
            </div>
            
            <!-- จำนวนไฟล์ที่ส่ง -->
            <div class="stat-card">
                <p><i class="fa fa-file-alt icon"></i> 
                    จำนวนไฟล์ที่ส่ง : 
                    <span style="font-size:1.2em; color:#2778c4; font-weight:700;"><?= $file_count ?></span>
                </p>
            </div>
            
            <!-- รายการหัวข้อที่ส่งแล้ว -->
            <div class="stat-card">
                <p><i class="fa fa-list-ol icon"></i> คุณได้ส่งหัวข้อ/บทที่ไปแล้ว :</p>
                <?php if ($sent_list): ?>
                    <ul class="sent-list">
                        <?php foreach ($sent_list as $sent): ?>
                            <li><?= htmlspecialchars($sent) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <span class="text-danger">ยังไม่มีการส่งไฟล์</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
