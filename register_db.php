<?php
session_start();
require_once "config.php";

// 1. รับค่าและทำความสะอาดข้อมูล
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// 2. ตรวจสอบความถูกต้องเบื้องต้น
if (empty($firstname) || empty($email) || empty($password)) {
  echo "<script>alert('กรุณากรอกข้อมูลให้ครบถ้วน');history.back();</script>";
  exit();
}

if ($password !== $confirm) {
  echo "<script>alert('รหัสผ่านไม่ตรงกัน');history.back();</script>";
  exit();
}

// 3. ตรวจสอบว่าอีเมลซ้ำหรือไม่
$chk = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($chk, "s", $email);
mysqli_stmt_execute($chk);
$res = mysqli_stmt_get_result($chk);

if (mysqli_fetch_assoc($res)) {
  echo "<script>alert('อีเมลนี้ถูกใช้ไปแล้ว กรุณาใช้ ईमेल อื่น');history.back();</script>";
  exit();
}

// 4. บันทึกข้อมูล (Hash รหัสผ่านก่อนเก็บ)
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO users (firstname, lastname, email, password, role) VALUES (?, ?, ?, ?, 'user')");
mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $email, $hash);

if (mysqli_stmt_execute($stmt)) {
  // สมัครสำเร็จ ส่งไปหน้า login.php
  echo "<script>
            alert('สมัครสมาชิกสำเร็จแล้ว! กรุณาเข้าสู่ระบบ');
            window.location='login.html'; 
          </script>";
} else {
  // กรณีเกิดข้อผิดพลาดที่ระบบ Database
  echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
}

mysqli_stmt_close($chk);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>