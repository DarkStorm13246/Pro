<?php
require_once '../condb.php';
require_once 'sidebar.php';

// Set timezone for Thailand
date_default_timezone_set('Asia/Bangkok');

// Check if teacher is logged in
if (!isset($_SESSION['teacher_login'])) {
    header("Location: ../login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_login'];

// Get count of students under this teacher's supervision
$stmt = $conn->prepare("
    SELECT COUNT(DISTINCT u.user_id) as student_count
    FROM users u
    JOIN `group` g ON u.group_id = g.g_id 
    WHERE g.teacher_id = ? AND u.level = 2
");
$stmt->execute([$teacher_id]);
$student_result = $stmt->fetch();
$student_count = $student_result['student_count'] ?? 0;

// Get count of project files
$stmt = $conn->prepare("
    SELECT COUNT(p.pj_id) as project_count
    FROM project p
    JOIN `group` g ON p.group1_id = g.g_id
    WHERE g.teacher_id = ?
");
$stmt->execute([$teacher_id]);
$project_result = $stmt->fetch();
$project_count = $project_result['project_count'] ?? 0;

// Get current events only
$stmt = $conn->prepare("
    SELECT 
        calendar_id,
        text,
        date,
        DATE_FORMAT(date, '%d/%m/%Y') as formatted_date,
        time as formatted_time
    FROM calendar 
    WHERE DATE(date) >= CURDATE()
    ORDER BY date ASC
");
$stmt->execute();
$calendar_events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format dates and convert to Thai year
foreach ($calendar_events as $key => $event) {
    $date = new DateTime($event['date']);
    $thaiYear = (int)$date->format('Y') + 543;
    $calendar_events[$key]['formatted_date'] = $date->format('d/m/') . $thaiYear;
    
    // Format time from database
    $dbTime = new DateTime($event['formatted_time']);
    $calendar_events[$key]['formatted_time'] = $dbTime->format('d/m/Y H:i');
}
?>

<body style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <!-- Header -->
        <div class="admin-header bg-primary text-white mb-4 rounded px-4 py-3 shadow-sm">
            <h1 class="h4 mb-1">แดชบอร์ดอาจารย์</h1>
            <p class="mb-0">สวัสดี, <?php echo $_SESSION['teacher_name'] ?? 'อาจารย์'; ?> ยินดีต้อนรับเข้าสู่ระบบจัดการโครงงาน</p>
        </div>

        <!-- Dashboard Stats -->
        <div class="row g-4 mb-4">
            <!-- Total Students -->
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">จำนวนนักศึกษา</h6>
                            <h3 class="mb-0"><?php echo $student_count; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Projects -->
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">ไฟล์โครงงานทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo $project_count; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error message -->
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- All Events Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h3 class="mb-0">กำหนดการทั้งหมด</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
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
                                <td colspan="3" class="text-center">ไม่มีกำหนดการ</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>