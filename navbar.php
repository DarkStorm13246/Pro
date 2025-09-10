<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
    .navbar-dark-custom {
        background: #23292f !important;
        min-height: 56px;
        box-shadow: 0 2px 8px 0 rgba(50,50,50,0.08);
        border-bottom: 2.5px solid #333;
        z-index: 1030;
    }
    .navbar-dark-custom .navbar-brand {
        color: #fff !important;
        font-weight: 700;
        font-size: 1.22rem;
        letter-spacing: .5px;
        display: flex;
        align-items: center;
    }
    .navbar-dark-custom .navbar-brand img {
        height: 38px;
        margin-right: 10px;
    }
    .navbar-dark-custom .navbar-user {
        color: #fff;
        font-size: 1.05rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 7px;
        letter-spacing: 0.5px;
    }
    .navbar-dark-custom .navbar-user i {
        font-size: 1.25em;
        color: #fff;
    }
    /* เพิ่ม padding ให้เนื้อหาเลื่อนลงมาหลัง navbar มากขึ้น */
    body {
        padding-top: 76px !important; /* เดิม 56px, เพิ่มขึ้นให้เว้นจาก navbar */
    }
    @media (max-width: 991.98px) {
        body { padding-top: 68px !important; }
        .navbar-dark-custom .navbar-brand img { height: 32px; }
    }
    @media (max-width: 600px) {
        body { padding-top: 58px !important; }
        .navbar-dark-custom .navbar-brand img { height: 26px; }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark-custom fixed-top">
    <div class="container-fluid px-4">
        <!-- โลโก้และชื่อระบบ -->
        <a class="navbar-brand" href="/Pro2/index.php">
            <img src="/Pro2/acces/img/IT_Logo.png" alt="IT Logo">
            ระบบจัดการโครงงาน IT
        </a>
        <div class="ms-auto navbar-user">
            <i class="fas fa-user-circle"></i>
            <?php
                if(isset($_SESSION['admin_login'])) {
                    echo "ผู้ดูแลระบบ";
                } elseif(isset($_SESSION['teacher_login'])) {
                    echo htmlspecialchars($_SESSION['teacher_name']);
                } elseif(isset($_SESSION['user_login'])) {
                    echo htmlspecialchars($_SESSION['user_name']);
                } else {
                    echo "ยังไม่ได้เข้าสู่ระบบ";
                }
            ?>
        </div>
    </div>
</nav>