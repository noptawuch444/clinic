<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login/login.php");
    exit;
}

switch ($_SESSION['role']) {

    case "admin":
        header("Location: admin/dashboard.php");
        break;

    case "staff":
        header("Location: staff/dashboard.php");
        break;

    case "doctor":
        header("Location: doctor/dashboard.php");
        break;

    default:
        echo "ไม่มีสิทธิ์เข้าใช้งานระบบนี้";
}
exit;
?>
