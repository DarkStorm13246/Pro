<?php
// Session is already started in navbar.php
require_once '../condb.php';

// ตรวจสอบสิทธิ์แอดมิน
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php");
    exit();
}

try {
    // ดึงข้อมูลนักศึกษาทั้งหมด
    $stmt = $conn->prepare("SELECT user_id, fullname, email, username FROM users WHERE level = 2 ORDER BY user_id DESC");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในการดึงข้อมูล: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการข้อมูลนักศึกษา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="container-fluid">

    <!-- Header -->
    <div class="admin-header bg-dark text-white mb-4 rounded px-4 py-3 shadow-sm">
        <h1 class="h4 mb-1">จัดการข้อมูลนักศึกษา</h1>
        <p class="mb-0">สวัสดี, <?php echo $_SESSION['admin_name'] ?? 'ผู้ดูแลระบบ'; ?> คุณสามารถดู / เพิ่ม / แก้ไข / ลบนักศึกษาได้ที่นี่</p>
    </div>

    <!-- Error message -->
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Student Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-user-graduate me-2"></i> รายชื่อนักศึกษา</span>
            <a href="student_add.php" class="btn btn-light btn-sm"><i class="fas fa-plus"></i> เพิ่มนักศึกษา</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th class="text-center">การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $index => $row): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td class="text-center">
                                        <a href="student_edit.php?id=<?php echo $row['user_id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> แก้ไข
                                        </a>
                                        <a href="student_delete.php?id=<?php echo $row['user_id']; ?>" 
                                           onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบนักศึกษาคนนี้?')" 
                                           class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> ลบ
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">ไม่พบนักศึกษา</td></tr>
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
