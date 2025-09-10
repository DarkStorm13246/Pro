<?php
// Session is already started in navbar.php
require_once '../condb.php';
// Check if teacher is logged in
if (!isset($_SESSION['teacher_login'])) {
    header("Location: ../login.php");
    exit();
}

// Get teacher's ID from session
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

// Get count of project files for teacher's groups
$stmt = $conn->prepare("
    SELECT COUNT(p.pj_id) as project_count
    FROM project p
    JOIN `group` g ON p.group1_id = g.g_id
    WHERE g.teacher_id = ?
");
$stmt->execute([$teacher_id]);
$project_result = $stmt->fetch();
$project_count = $project_result['project_count'] ?? 0;

// Get count of groups under this teacher
$stmt = $conn->prepare("
    SELECT COUNT(g_id) as group_count 
    FROM `group` 
    WHERE teacher_id = ?
");
$stmt->execute([$teacher_id]);
$group_result = $stmt->fetch();
$group_count = $group_result['group_count'] ?? 0;

// Get count of pending requests (projects waiting for approval)
$stmt = $conn->prepare("
    SELECT COUNT(p.pj_id) as pending_count
    FROM project p
    JOIN `group` g ON p.group1_id = g.g_id
    WHERE g.teacher_id = ? AND (p.approve_status IS NULL OR p.approve_status = 'pending')
");
$stmt->execute([$teacher_id]);
$pending_result = $stmt->fetch();
$pending_requests = $pending_result['pending_count'] ?? 0;

// Get current month and year
$month = isset($_GET['month']) ? intval($_GET['month']) : intval(date('m'));
$year = isset($_GET['year']) ? intval($_GET['year']) : intval(date('Y'));

// Convert to Thai year
$thai_year = $year + 543;

// Get first day of month and number of days
$first_day = mktime(0, 0, 0, $month, 1, $year);
$num_days = date('t', $first_day);
$first_day_of_week = date('w', $first_day);

// Thai month names
$thai_months = [
    1=>'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
    'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
];

// Get events from database
$stmt = $conn->prepare("
    SELECT 
        p.pj_id,
        p.project_name,
        p.approve_status,
        p.datetime as due_date, -- Using existing datetime field temporarily
        g.groupname
    FROM project p
    JOIN `group` g ON p.group1_id = g.g_id
    WHERE g.teacher_id = ? 
    AND MONTH(p.datetime) = ? 
    AND YEAR(p.datetime) = ?
");
$stmt->execute([$teacher_id, $month, $year]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Update the events array creation
$event_dates = [];
foreach ($events as $event) {
    $date = date('j', strtotime($event['due_date']));
    if ($date) { // Only add if we have a valid date
        $event_dates[$date][] = $event;
    }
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

            <!-- Pending Requests -->
            <!-- <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">คำขอที่รอดำเนินการ</h6>
                            <h3 class="mb-0"><?php echo $pending_requests; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Error message -->
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

    </div>

    <!-- Calendar -->
    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">ปฏิทินกิจกรรม/ส่งงาน</h3>
                    <div class="btn-group">
                        <a href="?month=<?= $month-1 ?>&year=<?= $month==1 ? $year-1 : $year ?>" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <button class="btn btn-outline-primary" onclick="location.href='?'">today</button>
                        <a href="?month=<?= $month+1 ?>&year=<?= $month==12 ? $year+1 : $year ?>" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <div class="btn-group">
                            <button class="btn btn-primary">month</button>
                            <button class="btn btn-outline-primary">week</button>
                        </div>
                    </div>
                </div>
                <h4 class="text-center mt-2"><?= $thai_months[$month] ?> <?= $thai_year ?></h4>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">อา.</th>
                            <th class="text-center">จ.</th>
                            <th class="text-center">อ.</th>
                            <th class="text-center">พ.</th>
                            <th class="text-center">พฤ.</th>
                            <th class="text-center">ศ.</th>
                            <th class="text-center">ส.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $day_count = 1;
                        $cell_count = 0;
                        
                        echo "<tr>";
                        
                        // Blank cells before first day
                        for ($i = 0; $i < $first_day_of_week; $i++) {
                            echo "<td class='text-muted bg-light'></td>";
                            $cell_count++;
                        }
                        
                        // Days of month
                        while ($day_count <= $num_days) {
                            if ($cell_count % 7 == 0) {
                                echo "</tr><tr>";
                            }
                            
                            $date_class = '';
                            if (date('Y-m-d') === date('Y-m-d', mktime(0,0,0,$month,$day_count,$year))) {
                                $date_class = 'bg-primary text-white';
                            }
                            
                            echo "<td class='position-relative' style='height:100px;'>";
                            echo "<div class='$date_class' style='position:absolute;top:5px;left:5px;'>{$day_count}</div>";
                            
                            // Show events for this day
                            if (isset($event_dates[$day_count])) {
                                echo "<div class='mt-4'>";
                                foreach ($event_dates[$day_count] as $event) {
                                    $status_class = $event['approve_status'] == 'pass' ? 'bg-success' : 'bg-warning';
                                    echo "<div class='$status_class text-white p-1 mb-1 small rounded'>";
                                    echo htmlspecialchars($event['project_name']);
                                    echo "</div>";
                                }
                                echo "</div>";
                            }
                            
                            echo "</td>";
                            
                            $day_count++;
                            $cell_count++;
                        }
                        
                        // Blank cells after last day
                        while ($cell_count % 7 != 0) {
                            echo "<td class='text-muted bg-light'></td>";
                            $cell_count++;
                        }
                        
                        echo "</tr>";
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    .calendar-event {
        margin-bottom: 2px;
        padding: 2px 4px;
        font-size: 0.8em;
        border-radius: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    </style>
</body>
</html>
