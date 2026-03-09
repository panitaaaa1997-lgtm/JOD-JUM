<?php
session_start(); // อย่าลืมใส่ session_start() ที่บรรทัดแรกสุด
require_once "config.php";

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

// 1. ดึงข้อมูลจากตาราง users
$stmt = mysqli_prepare($conn, "SELECT user_id, firstname, password, role, status FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($res);

// 2. ตรวจสอบว่ามีผู้ใช้นี้จริงไหม
if (!$user) {
  echo "<script>alert('ไม่พบอีเมลนี้');history.back();</script>";
  exit();
}

// 3. ตรวจสอบสถานะการโดนแบน
if ($user['status'] === 'banned') {
  echo "<script>alert('บัญชีถูกระงับ');history.back();</script>";
  exit();
}

// 4. ตรวจสอบรหัสผ่าน
if (!password_verify($pass, $user['password'])) {
  echo "<script>alert('รหัสผ่านไม่ถูกต้อง');history.back();</script>";
  exit();
}

// 5. ตั้งค่า Session เพื่อใช้งานในหน้าอื่นๆ
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['user_name'] = $user['firstname'];
$_SESSION['role'] = $user['role']; // เก็บ Role เพื่อใช้ตรวจสอบสิทธิ์นักเขียน

// 6. ส่วนสำคัญ: ตรวจสอบสิทธิ์เพื่อนำทาง (Redirect)
// เมื่อเช็ครหัสผ่านผ่านแล้ว
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['role'] = $user['role'];

header("Location: index.php"); // บังคับให้ไปหน้าแรกเท่านั้น
exit();
?>