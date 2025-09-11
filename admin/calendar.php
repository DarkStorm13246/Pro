<?php
session_start();
date_default_timezone_set('Asia/Bangkok'); // เพิ่มบรรทัดนี้
require_once '../condb.php';
require_once 'sidebar.php';

if (!isset($_SESSION['admin_login'])) {
    header('Location: ../login.php');
    exit();
}

// Generate form token if not exists
if (!isset($_SESSION['form_token'])) {
    $_SESSION['form_token'] = md5(uniqid());
}

// Handle AJAX delete request
if (isset($_POST['delete_id'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM calendar WHERE calendar_id = ?");
        $stmt->execute([$_POST['delete_id']]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}

// Handle AJAX edit request
if (isset($_POST['edit_id'])) {
    try {
        $currentTime = date('Y-m-d H:i:s'); // จะใช้เวลาตาม timezone ที่ตั้งไว้
        $stmt = $conn->prepare("UPDATE calendar SET text = ?, date = ?, time = ? WHERE calendar_id = ?");
        $stmt->execute([
            $_POST['text'],
            $_POST['date'],
            $currentTime,
            $_POST['edit_id']
        ]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}

// Handle form submission for new entries
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_id']) && !isset($_POST['edit_id'])) {
    if (!isset($_SESSION['last_submission']) || $_SESSION['last_submission'] !== $_POST['form_token']) {
        $text = $_POST['text'] ?? '';
        $date = $_POST['date'] ?? '';
        $currentTime = date('Y-m-d H:i:s'); // จะใช้เวลาตาม timezone ที่ตั้งไว้
        
        try {
            $stmt = $conn->prepare("INSERT INTO calendar (text, date, time) VALUES (?, ?, ?)");
            $stmt->execute([$text, $date, $currentTime]);
            
            // Store the token as last submission
            $_SESSION['last_submission'] = $_POST['form_token'];
            $_SESSION['form_token'] = md5(uniqid()); // Generate new token
            
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        } catch (PDOException $e) {
            $error = "ไม่สามารถบันทึกข้อมูลได้";
        }
    } else {
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
}

// Fetch calendar entries
$stmt = $conn->prepare("
    SELECT 
        calendar_id, 
        date, 
        text,
        time,
        DATE_FORMAT(time, '%d/%m/%Y %H:%i') as formatted_time
    FROM calendar 
    ORDER BY date DESC, time DESC
");
$stmt->execute();
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการปฏิทิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        /* Add these new styles */
        .main-content {
            margin-left: 280px; /* Adjust based on your sidebar width */
            padding: 20px;
        }
        
        .calendar-form {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            background: white;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .calendar-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .btn-submit {
            width: 100%;
            padding: 10px;
            margin-top: 1rem;
        }
        
        .calendar-entries {
            margin-bottom: 2rem;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="main-content">
            <div class="calendar-form">
                <div class="calendar-header">
                    <h2>เพิ่มกำหนดการ</h2>
                </div>
                
                <form method="POST" action="" id="addForm">
                    <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                    <div class="mb-3">
                        <label for="text" class="form-label">รายละเอียดกำหนดการ</label>
                        <textarea class="form-control" id="text" name="text" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">วันที่</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-submit">บันทึกกิจกรรม</button>
                </form>
            </div>
            
            <div class="calendar-entries mt-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">กำหนดการทั้งหมด</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>วันที่</th>
                                        <th>รายละเอียด</th>
                                        <th>เวลาที่บันทึก</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Update this section in the table body
                                    foreach ($entries as $entry) {
                                        $date = new DateTime($entry['date']);
                                        $thaiYear = (int)$date->format('Y') + 543;
                                        $thaiDate = sprintf("%02d/%02d/%d", 
                                            $date->format('d'),
                                            $date->format('m'),
                                            $thaiYear
                                        );
                                        
                                        echo "<tr>";
                                        echo "<td>{$thaiDate}</td>";
                                        echo "<td>{$entry['text']}</td>";
                                        echo "<td>{$entry['formatted_time']}</td>";  // This will show the original saved time
                                        echo "<td>
                                                <button type='button' 
                                                        class='btn btn-warning btn-sm edit-btn me-2' 
                                                        data-id='{$entry['calendar_id']}'
                                                        data-text='{$entry['text']}'
                                                        data-date='" . $date->format('Y-m-d') . "'>
                                                        แก้ไข
                                                </button>
                                                <button type='button' 
                                                        class='btn btn-danger btn-sm delete-btn' 
                                                        data-id='{$entry['calendar_id']}'>
                                                        ลบ
                                                </button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                    
                                    if (empty($entries)) {
                                        echo "<tr><td colspan='4' class='text-center'>ไม่มีกำหนดการ</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">แก้ไขกำหนดการ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit_id" name="edit_id">
                        <div class="mb-3">
                            <label for="edit_text" class="form-label">รายละเอียดกำหนดการ</label>
                            <textarea class="form-control" id="edit_text" name="text" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_date" class="form-label">วันที่</label>
                            <input type="date" class="form-control" id="edit_date" name="date" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-primary" id="saveEdit">บันทึก</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent double submission
        const addForm = document.getElementById('addForm');
        addForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            
            // Store submission in sessionStorage
            sessionStorage.setItem('lastSubmission', this.querySelector('[name="form_token"]').value);
        });

        // Check for previous submission
        const lastSubmission = sessionStorage.getItem('lastSubmission');
        if (lastSubmission) {
            sessionStorage.removeItem('lastSubmission');
            addForm.reset();
        }

        <?php if (isset($error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด',
            text: '<?php echo $error; ?>',
        });
        <?php endif; ?>

        // Date input formatting
        const dateInput = document.getElementById('date');
        dateInput.addEventListener('change', function() {
            if (this.value) {
                const date = new Date(this.value);
                const day = date.getDate().toString().padStart(2, '0');
                const month = (date.getMonth() + 1).toString().padStart(2, '0');
                const thaiYear = date.getFullYear() + 543;
                this.setAttribute('data-display-date', `${day}/${month}/${thaiYear}`);
            }
        });

        // Delete functionality
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const id = this.dataset.id;
                
                Swal.fire({
                    title: 'ยืนยันการลบ?',
                    text: "คุณต้องการลบกำหนดการนี้ใช่หรือไม่?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'ใช่, ลบเลย',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('calendar.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'delete_id=' + id
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            row.remove();
                            
                            // Check if table is empty
                            const tbody = document.querySelector('tbody');
                            if (tbody.children.length === 0) {
                                const emptyRow = document.createElement('tr');
                                emptyRow.innerHTML = '<td colspan="4" class="text-center">ไม่มีกำหนดการ</td>';
                                tbody.appendChild(emptyRow);
                            }
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'ลบข้อมูลสำเร็จ',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: 'ไม่สามารถลบข้อมูลได้',
                            });
                        });
                    }
                });
            });
        });

        // Edit functionality
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const text = this.dataset.text;
                const date = this.dataset.date;

                // Set modal fields
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_text').value = text;
                document.getElementById('edit_date').value = date;

                // Show modal
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });
        });

        // Save edited entry
        document.getElementById('saveEdit').addEventListener('click', function() {
            const id = document.getElementById('edit_id').value;
            const text = document.getElementById('edit_text').value;
            const date = document.getElementById('edit_date').value;

            fetch('calendar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `edit_id=${id}&text=${encodeURIComponent(text)}&date=${date}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');

                // Update table row
                const row = document.querySelector(`tr:has(.edit-btn[data-id="${id}"])`);
                row.querySelector('td:nth-child(1)').innerText = new Date(date).toLocaleDateString('th-TH');
                row.querySelector('td:nth-child(2)').innerText = text;
                row.querySelector('td:nth-child(3)').innerText = new Date().toLocaleString('th-TH');

                // Close modal
                const editModal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                editModal.hide();

                Swal.fire({
                    icon: 'success',
                    title: 'บันทึกการแก้ไขสำเร็จ',
                    showConfirmButton: false,
                    timer: 1500
                });
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถบันทึกการแก้ไขได้',
                });
            });
        });
    });
    </script>
</body>
</html>