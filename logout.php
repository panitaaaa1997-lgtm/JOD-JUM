<?php
session_start();
session_destroy(); // ทำลาย Session ทั้งหมด
header("location: index.php"); // ส่งกลับไปหน้าแรก
exit();
?>