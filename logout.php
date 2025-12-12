<?php
session_start();
session_unset();   // ล้างข้อมูล session
session_destroy(); // ทำลาย session ทั้งหมด

// ส่งกลับไปหน้า login
header("Location: login/login.php");
exit;
?>
