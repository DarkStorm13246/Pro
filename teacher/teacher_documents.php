<?php
session_start();
require_once '../condb.php';
// require_once '../navbar.php';
require_once 'sidebar.php';

if (!isset($_SESSION['teacher_login'])) {
    header('Location: ../../login.php');
    exit();
}

$teacher_id = $_SESSION['teacher_login'];

// --- อนุมัติ/ไม่อนุมัติโครงงาน (แบบ GET เหมือน teacher_request_manage) ---
if (isset($_GET['action'], $_GET['pj_id']) && in_array($_GET['action'], ['approve', 'reject'])) {
    $new_status = $_GET['action'] === 'approve' ? 'pass' : 'not_pass';
    try {
        $stmt = $conn->prepare("UPDATE project SET approve_status = ? WHERE pj_id = ?");
        $stmt->execute([$new_status, $_GET['pj_id']]);
        echo "<script>alert('อัปเดตสถานะโครงงานสำเร็จ');window.location='teacher_documents.php';</script>";
        exit;
    } catch (PDOException $e) {
        $error_message = 'เกิดข้อผิดพลาดในการอัปเดตสถานะ: ' . $e->getMessage();
    }
}

// --- บันทึกความคิดเห็นและไฟล์ตอบกลับ ---
if (isset($_POST['send_feedback'])) {
    $pj_id = $_POST['pj_id'];
    $feedback_text = $_POST['feedback_text'];
    $feedback_file = null;

    if (!empty($_FILES['feedback_file']['name'])) {
        $target_dir = "../../upload/feedback_files/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $filename = uniqid() . "_" . basename($_FILES["feedback_file"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["feedback_file"]["tmp_name"], $target_file)) {
            $feedback_file = "upload/feedback_files/" . $filename;
        }
    }
    $stmt = $conn->prepare("INSERT INTO project_feedback (pj_id, teacher_id, feedback_text, feedback_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$pj_id, $teacher_id, $feedback_text, $feedback_file]);
    echo "<script>alert('ส่งความคิดเห็นสำเร็จ');location.href=location.href;</script>";
    exit;
}

// --- ดึงเฉพาะโครงงานที่รับเป็นที่ปรึกษาแล้ว ---
$projects = [];
try {
    $stmt = $conn->prepare("
        SELECT p.pj_id, p.project_name, g.groupname, p.project_file, p.approve_status
        FROM project p
        LEFT JOIN `group` g ON p.group1_id = g.g_id
        WHERE g.status = 'มีที่ปรึกษา' AND g.teacher_id = ?
    ");
    $stmt->execute([$teacher_id]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในการดึงข้อมูลโครงงาน: ' . $e->getMessage();
}

// เพิ่มส่วนนี้ที่ด้านบนของไฟล์ หลัง session_start()
if (isset($_POST['ajax_approve'])) {
    $pj_id = $_POST['pj_id'];
    $status = $_POST['status'];
    try {
        $stmt = $conn->prepare("UPDATE project SET approve_status = ? WHERE pj_id = ?");
        $stmt->execute([$status, $pj_id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการโครงงาน</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .table thead th { background: #f1f5f9; }
        .project-header { background: #3c8dbc; color: #fff; border-radius: 8px; padding: 18px 28px; margin-bottom: 28px; }
        .main-content-teacher { margin-left: 220px; transition: margin .2s; }
        @media (max-width: 991.98px) { .main-content-teacher { margin-left: 0; } }
        @media (max-width: 600px) { .project-header { padding: 12px 10px; font-size: 1em; } }
        .group-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .group-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .modal-xl {
            max-width: 95%;
        }
        /* Fix z-index for nested modals */
        .modal-backdrop.show {
            z-index: 1040;
        }
        .modal {
            z-index: 1050;
        }
    </style>
</head>
<body style="background-color: #f8f9fa;">
<div class="main-content-teacher">
<div class="container-fluid py-4">
    <div class="project-header mb-4 d-flex align-items-center justify-content-between">
        <h2 class="h5 mb-0"><i class="fas fa-folder-open me-2"></i>จัดการโครงงาน</h2>
    </div>
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= $error_message ?></div>
    <?php endif; ?>
    <div class="row g-3">
        <?php if (!empty($projects)): ?>
            <?php 
            $groupedProjects = [];
            foreach ($projects as $project) {
                $groupName = $project['groupname'] ?? 'ไม่ระบุกลุ่ม';
                if (!isset($groupedProjects[$groupName])) {
                    $groupedProjects[$groupName] = [];
                }
                $groupedProjects[$groupName][] = $project;
            }
            ?>
            
            <?php foreach ($groupedProjects as $groupName => $groupProjects): ?>
                <div class="col-md-4">
                    <div class="card group-card" data-bs-toggle="modal" data-bs-target="#groupModal<?= md5($groupName) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($groupName) ?></h5>
                            <p class="card-text">จำนวนโครงงาน: <?= count($groupProjects) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Modal for each group -->
                <div class="modal fade" id="groupModal<?= md5($groupName) ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">โครงงานของกลุ่ม: <?= htmlspecialchars($groupName) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ชื่อโครงงาน</th>
                                                <th>กลุ่ม</th>
                                                <th>ไฟล์โครงงาน</th>
                                                <th>สถานะอนุมัติ</th>
                                                <th>การอนุมัติ</th>
                                                <th>ตอบกลับ/แสดงความคิดเห็น</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($groupProjects as $project): ?>
                                                <tr id="project-row-<?= $project['pj_id'] ?>">
                                                    <td><?= htmlspecialchars($project['project_name']) ?></td>
                                                    <td><?= htmlspecialchars($project['groupname'] ?? '-') ?></td>
                                                    <td>
                                                        <?php if (!empty($project['project_file'])): ?>
                                                            <a href="/Pro2/<?= htmlspecialchars($project['project_file']) ?>" target="_blank">
                                                                <?= htmlspecialchars(basename($project['project_file'])) ?>
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">ไม่มีไฟล์</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($project['approve_status'] == "pass") {
                                                            echo "<span class='badge bg-success'>ผ่าน</span>";
                                                        } else if ($project['approve_status'] == "not_pass") {
                                                            echo "<span class='badge bg-danger'>ไม่ผ่าน</span>";
                                                        } else {
                                                            echo "<span class='badge bg-secondary'>รออนุมัติ</span>";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($project['approve_status'] == 'not_pass'): ?>
                                                            <button type="button" class="btn btn-sm btn-success mb-1"
                                                                    onclick="approveProject('<?= $project['pj_id'] ?>', 'pass', this)">
                                                                <i class="fas fa-check"></i> อนุมัติใหม่
                                                            </button>
                                                        <?php elseif ($project['approve_status'] != 'pass'): ?>
                                                            <button type="button" class="btn btn-sm btn-success mb-1"
                                                                    onclick="approveProject('<?= $project['pj_id'] ?>', 'pass', this)">
                                                                <i class="fas fa-check"></i> อนุมัติ
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                    onclick="approveProject('<?= $project['pj_id'] ?>', 'not_pass', this)">
                                                                <i class="fas fa-times"></i> ไม่อนุมัติ
                                                            </button>
                                                        <?php else: ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <!-- Button trigger modal -->
                                                        <button class="btn btn-sm btn-success" onclick="openFeedbackModal('feedbackModal<?= $project['pj_id'] ?>')">
                                                            <i class="fas fa-comment"></i> ตอบกลับ
                                                        </button>
                                                        <!-- Feedback Modal -->
                                                        <div class="modal fade" id="feedbackModal<?= $project['pj_id'] ?>" tabindex="-1" aria-labelledby="feedbackLabel<?= $project['pj_id'] ?>" aria-hidden="true">
                                                          <div class="modal-dialog">
                                                            <form method="post" enctype="multipart/form-data">
                                                              <input type="hidden" name="pj_id" value="<?= $project['pj_id'] ?>">
                                                              <div class="modal-content">
                                                                <div class="modal-header">
                                                                  <h5 class="modal-title" id="feedbackLabel<?= $project['pj_id'] ?>">ตอบกลับโครงงาน</h5>
                                                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                  <div class="mb-3">
                                                                    <label>ความคิดเห็น</label>
                                                                    <textarea name="feedback_text" class="form-control" required></textarea>
                                                                  </div>
                                                                  <div class="mb-3">
                                                                    <label>ไฟล์แนบ (ถ้ามี)</label>
                                                                    <input type="file" name="feedback_file" class="form-control">
                                                                  </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                  <button type="submit" name="send_feedback" class="btn btn-success">ส่ง</button>
                                                                </div>
                                                              </div>
                                                            </form>
                                                          </div>
                                                        </div>
                                                        <?php
                                                        $stmt_fb = $conn->prepare("SELECT * FROM project_feedback WHERE pj_id = ? ORDER BY feedback_date DESC");
                                                        $stmt_fb->execute([$project['pj_id']]);
                                                        $feedbacks = $stmt_fb->fetchAll(PDO::FETCH_ASSOC);
                                                        foreach ($feedbacks as $fb) {
                                                            echo "<div class='alert alert-secondary mt-2'>";
                                                            echo "<b>ความคิดเห็น:</b> " . nl2br(htmlspecialchars($fb['feedback_text'])) . "<br>";
                                                            if ($fb['feedback_file']) {
                                                                echo "<a href='/Pro2/" . htmlspecialchars($fb['feedback_file']) . "' target='_blank'>ดาวน์โหลดไฟล์แนบ</a><br>";
                                                            }
                                                            echo "<small>เมื่อ: " . $fb['feedback_date'] . "</small>";
                                                            echo "</div>";
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">ไม่พบข้อมูลโครงงานที่ดูแล</div>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function approveProject(pj_id, status, btn) {
    const msg = status === 'pass' ? 'ยืนยันการอนุมัติโครงงานนี้?' : 'ยืนยันว่าไม่อนุมัติโครงงานนี้?';
    if (!confirm(msg)) return;

    const row = btn.closest('tr');
    const buttonCell = btn.closest('td');
    const statusCell = row.querySelector('td:nth-child(4)');

    // Update status immediately
    const newStatus = status === 'pass' 
        ? "<span class='badge bg-success'>ผ่าน</span>"
        : "<span class='badge bg-danger'>ไม่ผ่าน</span>";
    statusCell.innerHTML = newStatus;

    // Update buttons based on new status
    if (status === 'not_pass') {
        buttonCell.innerHTML = `
            <button type="button" class="btn btn-sm btn-success mb-1"
                    onclick="approveProject('${pj_id}', 'pass', this)">
                <i class="fas fa-check"></i> อนุมัติใหม่
            </button>`;
    } else {
        buttonCell.innerHTML = '<span class="text-muted">-</span>';
    }

    fetch('teacher_documents.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `ajax_approve=1&pj_id=${encodeURIComponent(pj_id)}&status=${encodeURIComponent(status)}`
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'เกิดข้อผิดพลาด');
            location.reload();
        }
    })
    .catch(err => {
        console.error(err);
        alert('เกิดข้อผิดพลาดในการดำเนินการ');
        location.reload();
    });
}

// ฟังก์ชันนี้จะแสดง modal เฉพาะของ feedback ที่ต้องการ
function openFeedbackModal(modalId) {
    var modal = new bootstrap.Modal(document.getElementById(modalId));
    modal.show();
}
</script>
</body>
</html>