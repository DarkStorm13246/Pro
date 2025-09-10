<?php
// Session is already started in navbar.php
require_once '../condb.php';

// ตรวจสอบสิทธิ์แอดมิน
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php");
    exit();
}

try {
    // จำนวนนักศึกษา 
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE level = 2");
    $total_students = $stmt->fetchColumn();

    // จำนวนอาจารย์ 
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE level = 1");
    $total_teachers = $stmt->fetchColumn();

    // โครงงานทั้งหมด
    $stmt = $conn->query("SELECT COUNT(*) FROM project");
    $total_projects = $stmt->fetchColumn();

    // กลุ่มทั้งหมด
    $stmt = $conn->query("SELECT COUNT(*) FROM `group`");
    $total_groups = $stmt->fetchColumn();

    // ตรวจสอบว่ามีตาราง group_request หรือไม่
    $has_group_request = false;
    $stmt = $conn->query("SHOW TABLES LIKE 'group_request'");
    if ($stmt->fetch()) {
        $has_group_request = true;
    }
    if ($has_group_request) {
        $stmt = $conn->query("SELECT COUNT(*) FROM group_request WHERE status = 'pending'");
        $pending_requests = $stmt->fetchColumn();
    } else {
        $pending_requests = '-';
    }
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในการดึงข้อมูล: ' . $e->getMessage();
    $total_students = $total_teachers = $total_projects = $total_groups = $pending_requests = '-';
}
?>
<body style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <!-- Header -->
        <div class="admin-header bg-dark text-white mb-4 rounded px-4 py-3 shadow-sm">
            <h1 class="h4 mb-1">แดชบอร์ดแอดมิน</h1>
            <p class="mb-0">สวัสดี, <?php echo $_SESSION['admin_name'] ?? 'ผู้ดูแลระบบ'; ?> ยินดีต้อนรับเข้าสู่ระบบจัดการโครงงาน</p>
        </div>

        <!-- Dashboard Stats -->
        <div class="row g-4 mb-4">
            <!-- Total Students -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">จำนวนนักศึกษา</h6>
                            <h3 class="mb-0"><?php echo $total_students; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Teachers -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">จำนวนอาจารย์</h6>
                            <h3 class="mb-0"><?php echo $total_teachers; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Projects -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">โครงงานทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo $total_projects; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Groups -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">กลุ่มทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo $total_groups; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Requests -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 mt-4 mt-xl-0">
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
        </div>

        <!-- Error message -->
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
