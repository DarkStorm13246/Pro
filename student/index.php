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
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e6e9e6ff;
            margin: 0;
        }
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            background: #fff;
            border-radius: 0;
            box-shadow: none;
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
        @media (max-width: 1200px) {
            .dashboard-container { max-width: 100%; }
        }
        @media (max-width: 900px) {
            .main-content { margin-left: 0; }
            .dashboard-container { padding: 32px 6vw 0 6vw; }
        }
        h1 {
            color: #213e70;
            margin-bottom: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 2em;
            text-align: left;
        }
        p.intro {
            color: #555;
            margin-bottom: 18px;
            font-size: 1.09em;
            text-align: left;
        }
        .calendar-section {
            margin-bottom: 32px;
            background: #f4f7ff;
            border-radius: 10px;
            box-shadow: 0 1px 8px #0001;
            padding: 26px 20px 20px 20px;
            width: 100%;
        }
        #calendar {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 6px #0001;
            padding: 10px;
        }
        .info-section {
            background: #f4f7ff;
            border-radius: 18px;
            box-shadow: 0 2px 18px rgba(33, 62, 112, 0.07);
            padding: 32px 35px 24px 35px;
            width: 100%;
            margin-bottom: 32px;
            margin-top: 6px;
        }
        .info-section .label {
            color: #213e70;
            font-weight: 700;
            font-size: 1.23em;
            margin-right: 10px;
            width: 180px;
            display: inline-block;
        }
        .info-section .value {
            color: #213e70;
            font-size: 1.18em;
            font-weight: 500;
        }
        .info-section .row {
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="dashboard-container">
            <h1>แดชบอร์ดนักศึกษา</h1>
            <p class="intro">
                ยินดีต้อนรับเข้าสู่ระบบนักศึกษา<br>
                ดูข้อมูลโครงงานและอาจารย์ที่ปรึกษาได้ที่นี่
            </p>
            <!-- ปฏิทินอยู่เหนือข้อมูลโครงงานและอาจารย์ -->
            <div class="calendar-section">
                <h2 style="color:#213e70; margin-bottom:18px;"><i class="fa fa-calendar-alt"></i> ปฏิทินกิจกรรม/ส่งงาน</h2>
                <div id="calendar"></div>
            </div>
            <div class="info-section">
                <div class="row">
                    <span class="label"><i class="fa fa-user"></i> อาจารย์ที่ปรึกษา :</span>
                    <span class="value"><?= $advisor_name ? htmlspecialchars($advisor_name) : "<span class='text-danger'>ยังไม่มีข้อมูล</span>" ?></span>
                </div>
                <div class="row">
                    <span class="label"><i class="fa fa-book"></i> โครงงานหลัก :</span>
                    <span class="value"><?= $main_project_name ? htmlspecialchars($main_project_name) : "<span class='text-danger'>ยังไม่มีข้อมูล</span>" ?></span>
                </div>
            </div>
            <!-- สามารถเพิ่ม card อื่นๆ หรือข้อมูลอื่นๆ ตามต้องการด้านล่างนี้ -->
        </div>
    </div>
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 520,
            locale: 'th',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            events: [
                // ตัวอย่าง event สามารถดึงจากฐานข้อมูลในอนาคต
                {
                    title: 'ส่งแบบขอสอบหัวข้อโครงงาน',
                    start: '2025-09-10'
                },
                {
                    title: 'สอบปลายภาค',
                    start: '2025-09-24'
                },
                {
                    title: 'กิจกรรมกลุ่ม',
                    start: '2025-09-15'
                }
            ]
        });
        calendar.render();
    });
    </script>
</body>
</html>