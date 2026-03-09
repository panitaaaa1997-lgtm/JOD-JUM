<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_web";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// ตั้งค่าภาษาไทยให้รองรับ utf8mb4
mysqli_set_charset($conn, "utf8mb4");

// --- เพิ่มส่วนนี้ลงไปครับ ---
/**
 * ฟังก์ชันตรวจสอบการเข้าสู่ระบบ
 * ถ้าไม่ได้ Login จะถูกส่งกลับไปหน้า Login ทันที
 */
function requireLogin()
{
  // เช็คว่ามี session user_id หรือไม่
  if (!isset($_SESSION['user_id'])) {
    // ดีดกลับไปหน้า login (ตรวจสอบ Path ให้ตรงกับโฟลเดอร์คุณด้วยนะครับ)
    // ถ้าไฟล์ login.php อยู่โฟลเดอร์นอก ให้ใช้ ../login.php
    header("Location: ../login.php");
    exit();
  }
}
// -----------------------
?>