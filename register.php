<?php
require 'condb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'] ?? 'student';
    $fullname = $_POST['fullname'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $student_id = $_POST['student_id'] ?? '';
    $email = $_POST['email'] ?? '';
    $level = ($role === 'teacher') ? 1 : 2;
    $profile_img = "";
    $project_id = null;
    $group_id = null;
    $class = null;

    // ตรวจสอบรหัสผ่านตรงกันหรือไม่
    if ($password !== $confirm_password) {
        $result = "password_not_match";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            // ตรวจสอบอีเมลซ้ำ (สำหรับอาจารย์) หรือรหัสนักศึกษาซ้ำ (สำหรับนักศึกษา)
            if ($role === 'teacher') {
                $sqlCheck = "SELECT COUNT(*) FROM users WHERE email = ?";
                $stmtCheck = $conn->prepare($sqlCheck);
                $stmtCheck->bindParam(1, $email);
            } else {
                $sqlCheck = "SELECT COUNT(*) FROM users WHERE student_id = ?";
                $stmtCheck = $conn->prepare($sqlCheck);
                $stmtCheck->bindParam(1, $student_id);
            }
            $stmtCheck->execute();
            $exists = $stmtCheck->fetchColumn();

            if ($exists > 0) {
                $result = ($role === 'teacher') ? "email_exists" : "student_exists";
            } else {
                $sql = "INSERT INTO users (student_id, fullname, password, level, email, project_id, group_id, profile_img) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(1, $student_id, PDO::PARAM_STR);
                $stmt->bindParam(2, $fullname, PDO::PARAM_STR);
                $stmt->bindParam(3, $passwordHash, PDO::PARAM_STR);
                $stmt->bindParam(4, $level, PDO::PARAM_INT);
                $stmt->bindParam(5, $email, PDO::PARAM_STR);
                $stmt->bindParam(6, $project_id, PDO::PARAM_STR);
                $stmt->bindParam(7, $group_id, PDO::PARAM_STR);
                $stmt->bindParam(8, $profile_img, PDO::PARAM_STR);
                $stmt->execute();
                $result = "success";
            }
        } catch (Exception $e) {
            $result = "error";
        }
    }

    // SweetAlert2
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    if ($result === "success") {
        echo '<script>
            setTimeout(function() {
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "สมัครสมาชิกสำเร็จ",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = "login.php";
                });
            }, 10);
        </script>';
    } elseif ($result === "email_exists") {
        echo '<script>
            setTimeout(function() {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "อีเมลนี้ถูกใช้งานแล้ว",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = "register.php";
                });
            }, 10);
        </script>';
    } elseif ($result === "student_exists") {
        echo '<script>
            setTimeout(function() {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "รหัสนักศึกษานี้ถูกใช้งานแล้ว",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = "register.php";
                });
            }, 10);
        </script>';
    } elseif ($result === "password_not_match") {
        echo '<script>
            setTimeout(function() {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "รหัสผ่านไม่ตรงกัน",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = "register.php";
                });
            }, 10);
        </script>';
    } else {
        echo '<script>
            setTimeout(function() {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "เกิดข้อผิดพลาด",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = "register.php";
                });
            }, 10);
        </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Kanit', Arial, sans-serif;
            /* background: linear-gradient(135deg, #FF1E00 0%, #d13c2f 100%); */
            background:#000000;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-container {
            width: 420px;
            padding: 40px 35px 30px 35px;
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(156,35,32, 0.18);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .register-container::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 180px; height: 180px;
            background: linear-gradient(135deg, #ffe7e7 0%, #ffede5 100%);
            border-radius: 50%;
            opacity: 0.18;
            z-index: 0;
        }
        .register-container h2 {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 28px;
            letter-spacing: 1px;
            z-index: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .register-container h2 i {
            color: #111;
        }
        .register-container form {
            z-index: 1;
            position: relative;
        }
        .input-group {
            position: relative;
            margin-bottom: 22px;
        }
        .input-group label {
            display: block;
            margin-bottom: 7px;
            color: #212121;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .input-group i {
            position: absolute;
            top: 38px;
            left: 12px;
            color: #111;
            font-size: 1.1rem;
        }
        .register-container input[type="text"],
        .register-container input[type="password"],
        .register-container input[type="email"] {
            width: 100%;
            padding: 12px 12px 12px 38px;
            border: 1.5px solid #d1b7b7;
            border-radius: 6px;
            background: #fff7f7;
            font-size: 1rem;
            color: #212121;
            transition: border 0.2s;
            outline: none;
        }
        .register-container input[type="text"]:focus,
        .register-container input[type="password"]:focus,
        .register-container input[type="email"]:focus {
            border: 1.5px solid #388e3c;
            background: #fff;
            color: #212121;
        }
        .register-container input[type="submit"] {
            width: 100%;
            padding: 13px;
            background: linear-gradient(90deg, #43a047 0%, #388e3c 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(67,160,71, 0.10);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .register-container input[type="submit"]:hover {
            background: linear-gradient(90deg, #388e3c 0%, #43a047 100%);
            box-shadow: 0 6px 24px rgba(67,160,71, 0.13);
        }
        @media (max-width: 500px) {
            .register-container {
                width: 98vw;
                padding: 20px 5vw;
            }
        }
        .register-container a {
            color: #43a047;
            text-decoration: underline;
            font-weight: 600;
        }
        .register-container a:hover {
            color: #388e3c;
        }
        .role-group {
            display: flex;
            gap: 18px;
            margin-bottom: 22px;
            justify-content: center;
        }
        .role-group label {
            font-weight: 700;
            margin-bottom: 0;
            cursor: pointer;
        }
    </style>
    <script>
        function toggleRoleFields() {
            var role = document.querySelector('input[name="role"]:checked').value;
            document.getElementById('student-fields').style.display = (role === 'student') ? 'block' : 'none';
            document.getElementById('teacher-fields').style.display = (role === 'teacher') ? 'block' : 'none';
        }
        window.addEventListener('DOMContentLoaded', function() {
            toggleRoleFields();
            var radios = document.querySelectorAll('input[name="role"]');
            radios.forEach(function(radio) {
                radio.addEventListener('change', toggleRoleFields);
            });
        });
    </script>
</head>
<body>
    <div class="register-container">
        <h2><i class="fa-solid fa-user-plus"></i> สมัครสมาชิก</h2>
        <form action="register.php" method="post">
            <div class="role-group">
                <label>
                    <input type="radio" name="role" value="student" checked> นักศึกษา
                </label>
                <label>
                    <input type="radio" name="role" value="teacher"> อาจารย์
                </label>
            </div>
            <div id="student-fields">
                <div class="input-group">
                    <label for="student_id">รหัสนักศึกษา</label>
                    <i class="fa-solid fa-id-card"></i>
                    <input type="text" id="student_id" name="student_id" pattern="[0-9]{1,10}" maxlength="10" inputmode="numeric" title="กรุณากรอกตัวเลขไม่เกิน 10 หลัก" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)">
                </div>
            </div>
            <div id="teacher-fields" style="display:none;">
                <div class="input-group">
                    <label for="email">อีเมล (สำหรับอาจารย์)</label>
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="email" name="email">
                </div>
            </div>
            <div class="input-group">
                <label for="fullname">ชื่อ-นามสกุล</label>
                <i class="fa-solid fa-user"></i>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="input-group">
                <label for="password">รหัสผ่าน</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" required pattern=".{6,}" title="รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร">
            </div>
            <div class="input-group">
                <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <input type="submit" value="สมัครสมาชิก">
        </form>
        <p style="text-align: center; margin-top: 20px;">
            <a href="login.php">มีบัญชีผู้ใช้แล้ว? เข้าสู่ระบบ</a> 
        </p>
    </div>
</body>
</html>