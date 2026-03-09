<?php
session_start();
include 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูลของคุณ

if (!isset($_SESSION['user_id']) || !isset($_POST['submit_upload'])) {
    header("Location: writer_dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$title = $_POST['title'];
$category = $_POST['category'];
$price = $_POST['price'];
$description = $_POST['description'];

// ✅ แยกโฟลเดอร์สำหรับรูปปก และ PDF
$cover_dir = "uploads/covers/";
$sheets_dir = "uploads/sheets/";

// สร้างโฟลเดอร์ถ้ายังไม่มี
if (!is_dir($cover_dir)) {
    mkdir($cover_dir, 0777, true);
}
if (!is_dir($sheets_dir)) {
    mkdir($sheets_dir, 0777, true);
}

// ฟังก์ชันล้างชื่อไฟล์ให้ไม่มีช่องว่างป้องกันบั๊กแสดงรูป
function cleanFileName($filename)
{
    return time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $filename);
}

// จัดการรูปหน้าปก → uploads/covers/
$cover_name = cleanFileName($_FILES['cover_image']['name']);
$cover_target = $cover_dir . $cover_name;

// จัดการไฟล์ PDF → uploads/sheets/
$pdf_name = cleanFileName($_FILES['file_path']['name']);
$pdf_target = $sheets_dir . $pdf_name;

// ตรวจสอบการย้ายไฟล์ไปยัง Server
if (
    move_uploaded_file($_FILES['cover_image']['tmp_name'], $cover_target) &&
    move_uploaded_file($_FILES['file_path']['tmp_name'], $pdf_target)
) {

    // บันทึกชื่อไฟล์ลงฐานข้อมูล (VARCHAR)
    $sql = "INSERT INTO seller (user_id, title, description, price, category, file_path, cover_image, views, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issdsss", $user_id, $title, $description, $price, $category, $pdf_name, $cover_name);

    if ($stmt->execute()) {
        echo "<script>alert('อัปโหลดข้อมูลสำเร็จ!'); window.location='writer_dashboard.php';</script>";
    } else {
        echo "Database Error: " . $conn->error;
    }
} else {
    echo "เกิดข้อผิดพลาดในการอัปโหลดไฟล์ไปยัง Server";
}
?>