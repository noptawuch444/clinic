<?php
// index.php — หน้าเมนูหลักง่าย ๆ
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการคิวคลินิก</title>
    <style>
        body { font-family: Tahoma, sans-serif; padding: 20px; }
        a { display: block; margin: 8px 0; font-size: 18px; }
        h1 { color: #2c3e50; }
        .box { border: 1px solid #ccc; padding: 15px; border-radius: 8px; max-width: 400px; }
    </style>
</head>
<body>
    <h1>ระบบจัดการคิวคลินิก</h1>
    <div class="box">
        <a href="patients/add_patient.php">➕ เพิ่มข้อมูลผู้ป่วย</a>
        <a href="queues/create_queue.php">🎫 ออกคิวให้ผู้ป่วย</a>
        <!-- ภายหลังเราจะเพิ่ม: แสดงคิว, หน้าหมอ, รายงาน ฯลฯ -->
    </div>
</body>
</html>
