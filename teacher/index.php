<?php
session_start();

// Configuration and utilities
require_once('../condb.php');

// Authentication check
if (!isset($_SESSION['teacher_login']) || !$_SESSION['teacher_login']) {
    header("Location: ../login.php");
    exit();
}

// Include header and navigation
include_once('../header.php');
// include_once('../navbar.php');
?>

<!-- Main container -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 px-0 sidebar">
            <?php include_once('sidebar.php'); ?>
        </nav>

        <!-- Main content area -->
        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <?php
                if (file_exists('dashboard.php')) {
                    include_once('dashboard.php');
                } else {
                    echo '<div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            ไม่พบไฟล์แดชบอร์ด กรุณาตรวจสอบการติดตั้งระบบ
                            <hr>
                            <p class="mb-0">โปรดติดต่อผู้ดูแลระบบเพื่อแก้ไขปัญหานี้</p>
                          </div>';
                }
                ?>
            </div>
        </main>
    </div>
</div>


