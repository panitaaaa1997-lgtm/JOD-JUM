<?php
session_start();
require_once "config.php";

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

// 1. ค้นหาผู้ใช้ที่ต้องมี Role เป็น 'seller' เท่านั้น
$stmt = mysqli_prepare($conn, "SELECT user_id, firstname, password, role, status FROM users WHERE email=? AND role='admin' LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);

// 2. ตรวจสอบเงื่อนไขต่างๆ
if (!$user) {
    echo "<script>alert('ขออภัย บัญชีนี้ไม่มีสิทธิ์เข้าถึงระบบนักเขียน'); window.location='writer_login.php';</script>";
    exit();
}

if ($user['status'] === 'banned') {
    echo "<script>alert('บัญชีนักเขียนของคุณถูกระงับ กรุณาติดต่อแอดมิน'); window.location='writer_login.php';</script>";
    exit();
}

if (!password_verify($pass, $user['password'])) {
    echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location='writer_login.php';</script>";
    exit();
}

// 3. เริ่ม Session นักเขียน
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['firstname'] = $user['firstname'];
$_SESSION['role'] = $user['role'];

// 4. ส่งไปหน้า Dashboard
header("Location: writer_dashboard.php");
exit();
?>