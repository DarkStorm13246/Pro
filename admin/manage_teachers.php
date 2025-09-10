<?php
// Session is already started in navbar.php
require_once '../condb.php';

// ตรวจสอบสิทธิ์แอดมิน
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php");
    exit();
}

try {
    // ดึงข้อมูลอาจารย์ทั้งหมด (level = 1)
    $stmt = $conn->query("SELECT user_id, fullname, email, phone, username FROM users WHERE level = 1 ORDER BY fullname ASC");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในการดึงข้อมูล: ' . $e->getMessage();
    $teachers = [];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการข้อมูลอาจารย์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
</head>
<body style="background-color: #f8f9fa;">
    <div class="container-fluid">

        <!-- Header -->
        <div class="admin-header bg-dark text-white mb-4 rounded px-4 py-3 shadow-sm">
            <h1 class="h4 mb-1">จัดการข้อมูลอาจารย์</h1>
            <p class="mb-0">สวัสดี, <?php echo $_SESSION['admin_name'] ?? 'ผู้ดูแลระบบ'; ?> คุณสามารถเพิ่ม/แก้ไข/ลบข้อมูลอาจารย์ได้ที่นี่</p>
        </div>

        <!-- Error -->
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Add Teacher Button -->
        <div class="mb-3">
            <a href="add_teacher.php" class="btn btn-success">
                <i class="fas fa-plus"></i> เพิ่มอาจารย์ใหม่
            </a>
        </div>

        <!-- Teachers Table -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-3">รายชื่ออาจารย์ทั้งหมด</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>อีเมล</th>
                                <th>เบอร์โทร</th>
                                <th>ชื่อผู้ใช้</th>
                                <th>การจัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($teachers)): ?>
                                <?php foreach ($teachers as $index => $t): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($t['fullname']); ?></td>
                                    <td><?php echo htmlspecialchars($t['email']); ?></td>
                                    <td><?php echo htmlspecialchars($t['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($t['username']); ?></td>
                                    <td>
                                        <a href="edit_teacher.php?id=<?php echo $t['user_id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> แก้ไข
                                        </a>
                                        <a href="delete_teacher.php?id=<?php echo $t['user_id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบอาจารย์คนนี้?');">
                                           <i class="fas fa-trash"></i> ลบ
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">ไม่พบข้อมูลอาจารย์</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
