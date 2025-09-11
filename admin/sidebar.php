<?php
?>
<div class="sidebar">
    <h2><span style="font-size:1.5em;vertical-align:middle;">⚙️</span> ผู้ดูแลระบบ</h2>
    <ul>
        <li><a href="index.php">🏠 หน้าหลัก</a></li>
        <li><a href="profile_admin.php">👤 โปรไฟล์</a></li>
        <li><a href="manage_student.php">🎓 จัดการนักศึกษา</a></li>
        <li><a href="manage_teachers.php">🧑‍🏫 จัดการอาจารย์</a></li>
        <li><a href="group.php">👥 จัดการกลุ่มโครงงาน</a></li>
        <!-- <li><a href="documents.php">📂 จัดการโครงงาน</a></li>
        <li><a href="admin_documents.php">📑 จัดการเอกสาร</a></li> -->
        <li><a href="progress_admin.php">📊 การติดตามโครงงาน</a></li>
        <li><a href="calendar.php">📅 ปฏิทินกิจกรรม</a></li>
        <li><a href="../logout.php">🚪 ออกจากระบบ</a></li>
    </ul>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap');
.sidebar {
    background: linear-gradient(135deg, #1B56FD, #0a2c91);
    color: #fff;
    height: 100vh;
    position: fixed;
    left: 0; top: 0;
    width: 260px;
    padding-top: 30px;
    font-family: 'Kanit', 'Segoe UI', Arial, sans-serif;
    z-index: 1000;
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 32px;
    font-size: 1.5em;
    font-weight: 700;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.sidebar ul li {
    border-bottom: 1px solid rgba(255,255,255,0.08);
    transition: background 0.2s;
}
.sidebar ul li:last-child {
    border-bottom: none;
}
.sidebar ul li a {
    color: #fff;
    text-decoration: none;
    display: flex;
    align-items: center;
    padding: 16px 32px;
    font-size: 1.08em;
    font-weight: 500;
    border-radius: 8px 0 0 8px;
    transition: background 0.2s, padding-left 0.2s, color 0.2s;
    position: relative;
}
.sidebar ul li a:hover {
    background: rgba(255,255,255,0.13);
    color: #ffe082;
    padding-left: 40px;
    box-shadow: 2px 4px 16px 0 rgba(36,90,141,0.08);
}
.sidebar ul li a::before {
    content: '';
    display: block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #ffe082;
    margin-right: 12px;
    opacity: 0;
    transition: opacity 0.2s;
}
.sidebar ul li a:hover::before {
    opacity: 1;
}
@media (max-width: 700px) {
    .sidebar {
        width: 100vw;
        height: auto;
        position: relative;
        border-radius: 0 0 18px 18px;
        box-shadow: 0 2px 12px 0 rgba(60, 80, 120, 0.10);
    }
    .sidebar ul li a {
        padding: 14px 18px;
        font-size: 1em;
    }
}
</style>

