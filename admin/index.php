<?php
session_start();
require_once '../condb.php';
require_once 'sidebar.php';

if (!isset($_SESSION['admin_login'])) {
    header('Location: ../login.php');
    exit();
}
$admin_id = $_SESSION['admin_login'];

// จำนวนผู้ใช้นักศึกษา
$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE level = 2");
$student_count = $stmt->fetchColumn();

// จำนวนอาจารย์
$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE level = 1"); // ถ้า level=1 คือ teacher
$teacher_count = $stmt->fetchColumn();


// จำนวนกลุ่มโครงงาน
$stmt = $conn->query("SELECT COUNT(*) FROM `group`");
$group_count = $stmt->fetchColumn();

// จำนวนโครงงาน
$stmt = $conn->query("SELECT COUNT(*) FROM project");
$project_count = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
        .stat-card {
            background: linear-gradient(120deg,#e5f0ff 80%,#faf7f7 100%);
            border-radius: 10px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06);
            padding: 18px 20px;
            width: 100%;
            text-align: left;
            margin-bottom: 28px;
            border: 1.5px solid #e3e3e3;
            font-size: 1.17em;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .stat-card .icon {
            font-size: 2.1em;
            color: #2778c4;
        }
        .stat-card strong {
            display: block;
            font-size: 1.1em;
            color: #213e70;
        }
        .stat-card .value {
            font-size: 1.5em;
            font-weight: 700;
            color: #2778c4;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="dashboard-container">
            <h1>แดชบอร์ดผู้ดูแลระบบ</h1>
            <p class="intro">สรุปภาพรวมของระบบ เช่น จำนวนนักศึกษา อาจารย์ กลุ่มโครงงาน และโครงงานทั้งหมด</p>

            <div class="stat-card">
                <span class="icon"><i class="fa fa-user-graduate"></i></span>
                <div>
                    <strong>จำนวนนักศึกษา</strong>
                    <span class="value"><?= $student_count ?></span>
                </div>
            </div>

            <div class="stat-card">
                <span class="icon"><i class="fa fa-chalkboard-teacher"></i></span>
                <div>
                    <strong>จำนวนอาจารย์</strong>
                    <span class="value"><?= $teacher_count ?></span>
                </div>
            </div>

            <div class="stat-card">
                <span class="icon"><i class="fa fa-users"></i></span>
                <div>
                    <strong>จำนวนกลุ่มโครงงาน</strong>
                    <span class="value"><?= $group_count ?></span>
                </div>
            </div>

            <div class="stat-card">
                <span class="icon"><i class="fa fa-folder-open"></i></span>
                <div>
                    <strong>จำนวนโครงงานทั้งหมด</strong>
                    <span class="value"><?= $project_count ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
