<?php
?>
<div class="sidebar">
    <h2><span style="font-size:1.5em;vertical-align:middle;">🧑‍🏫</span>อาจารย์</h2>
    <ul>
        <li><a href="index.php">🏠 หน้าหลัก</a></li>
        <li><a href="edit_profile.php">👤 โปรไฟล์</a></li>
        <li><a href="teacher_request_manage.php">📩 จัดการคำร้อง</a></li>
        <li><a href="group.php">👥 กลุ่มที่ปรึกษา</a></li>
        <li><a href="teacher_documents.php">📂 จัดการโครงงาน</a></li>
        <li><a href="progress_teacher.php">📊 ความคืบหน้า</a></li>
        <li><a href="../logout.php">🚪 ออกจากระบบ</a></li>
    </ul>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap');

.sidebar {
    background: linear-gradient(135deg, #1B56FD);
    color: #fff;
    width: 220px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0; /* เปลี่ยนจาก 60px เป็น 0 */
    padding-top: 90px; /* เพิ่ม padding-top เพื่อให้เนื้อหาไม่ทับกับ navbar */
    box-shadow: 2px 0 18px rgba(60, 80, 120, 0.15);
    font-family: 'Kanit', sans-serif;
    z-index: 900; /* ลด z-index ให้ต่ำกว่า navbar */
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 32px;
    font-size: 1.5em;
    font-weight: 700;
    text-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li {
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.sidebar ul li:last-child {
    border-bottom: none;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    padding: 16px 32px;
    font-size: 1.08em;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    border-radius: 8px 0 0 8px;
    transition: background 0.2s, padding-left 0.2s, color 0.2s;
}

.sidebar ul li a:hover {
    background: rgba(255,255,255,0.13);
    color: #ffe082;
    padding-left: 40px;
    box-shadow: 2px 4px 16px rgba(36,90,141,0.08);
}

@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        top: 0;
        border-radius: 0 0 18px 18px;
        box-shadow: 0 2px 12px rgba(60, 80, 120, 0.10);
    }
}
</style>
