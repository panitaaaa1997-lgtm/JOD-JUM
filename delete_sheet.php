<?php
session_start();
require_once 'config.php';

// 1. ตรวจสอบว่าเข้าสู่ระบบหรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = (int) $_SESSION['user_id'];

// 2. ตรวจสอบว่ามีการส่ง ID ที่ต้องการลบมาหรือไม่
if (isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];

    // 3. ป้องกันการลบข้อมูลของคนอื่น 
    // ตรวจสอบว่า product_id นี้เป็นของผู้ใช้งาน (user_id) คนนี้จริงๆ หรือไม่
    $check_stmt = $conn->prepare("SELECT product_id FROM seller WHERE product_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $product_id, $uid);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // 4. เริ่มกระบวนการลบ
        // หมายเหตุ: หากมีการเก็บไฟล์จริงในเครื่อง ควรลบไฟล์ภาพ/PDF ออกด้วย
        $delete_stmt = $conn->prepare("DELETE FROM seller WHERE product_id = ? AND user_id = ?");
        $delete_stmt->bind_param("ii", $product_id, $uid);

        if ($delete_stmt->execute()) {
            // ลบสำเร็จ กลับไปหน้า Dashboard พร้อมแจ้งสถานะ
            header("Location: writer_dashboard.php?delete=success");
        } else {
            // เกิดข้อผิดพลาดทางเทคนิค
            header("Location: writer_dashboard.php?delete=error");
        }
    } else {
        // ไม่พบข้อมูลหรือไม่มีสิทธิ์ลบ (เช่น พยายามแก้ URL เพื่อลบของคนอื่น)
        header("Location: writer_dashboard.php?delete=denied");
    }
} else {
    // ไม่มี ID ส่งมา
    header("Location: writer_dashboard.php");
}
exit();
?>