<?php
session_start();
require_once 'config.php';

// 1. ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = (int) $_SESSION['user_id'];

// 2. ดึงข้อมูลนามปากกา
$stmt_writer = $conn->prepare("SELECT pen_name FROM writer WHERE user_id = ? LIMIT 1");
$stmt_writer->bind_param("i", $uid);
$stmt_writer->execute();
$writer = $stmt_writer->get_result()->fetch_assoc();
$penName = ($writer) ? $writer['pen_name'] : ($_SESSION['firstname'] ?? 'นักเขียน');

// 3. ดึงรายได้รวม
$stmt_sales = $conn->prepare("SELECT SUM(amount) as total FROM sales_history WHERE seller_id = ?");
$stmt_sales->bind_param("i", $uid);
$stmt_sales->execute();
$totalEarnings = $stmt_sales->get_result()->fetch_assoc()['total'] ?? 0;

// 4. ดึงรายการสินค้าทั้งหมด
$stmt_prod = $conn->prepare("SELECT * FROM seller WHERE user_id = ? ORDER BY created_at DESC");
$stmt_prod->bind_param("i", $uid);
$stmt_prod->execute();
$productResult = $stmt_prod->get_result();
$totalProducts = $productResult->num_rows;

// 5. ฟังก์ชันจัดการรูปภาพ (แก้ไขให้รองรับทั้ง Path และ BLOB ตามโครงสร้างโฟลเดอร์ของคุณ)
function getProductImage($img_val)
{
    $default_img = 'https://cdn-icons-png.flaticon.com/512/4076/4076432.png';

    if (empty($img_val))
        return $default_img;

    // ถ้าเป็นข้อมูล BLOB (ตรวจสอบเบื้องต้นจากความยาวและไม่มีนามสกุลไฟล์)
    if (strpos($img_val, '.') === false && strlen($img_val) > 20) {
        return 'data:image/jpeg;base64,' . base64_encode($img_val);
    }

    // ถ้าเป็นชื่อไฟล์ ให้ค้นหาในโฟลเดอร์ที่ปรากฏในเครื่องคุณ
    $img_name = trim($img_val);
    $paths = [
        "uploads/covers/" . $img_name,
        "../uploads/covers/" . $img_name,
        "uploads/" . $img_name
    ];

    foreach ($paths as $path) {
        if (file_exists($path))
            return $path;
    }

    return $default_img;
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writer Dashboard - Jod-Jum</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #ff4d8d;
            --primary-light: #ff85b3;
            --neon-pink: 0 0 15px rgba(255, 77, 141, 0.6);
            --dark-blue: #1c2533;
            --sidebar-width: 280px;
            --bg-gray: #f0f4f8;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Kanit', sans-serif;
            background: var(--bg-gray);
            margin: 0;
            display: flex;
            color: var(--dark-blue);
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1c2533 0%, #2c3a4e 100%);
            min-height: 100vh;
            color: white;
            padding: 40px 20px;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--primary-pink), #4facfe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 50px;
        }

        .menu-item {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #aeb9cc;
            text-decoration: none;
            border-radius: 18px;
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .menu-item:hover,
        .menu-item.active {
            background: var(--primary-pink);
            color: white;
            box-shadow: var(--neon-pink);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px 60px;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .btn-add {
            background: linear-gradient(45deg, var(--primary-pink), var(--primary-light));
            color: white;
            padding: 15px 30px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(255, 77, 141, 0.3);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        /* Table Design */
        .sheet-list-container {
            background: white;
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.03);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        th {
            text-align: left;
            padding: 0 20px;
            color: #94a3b8;
            font-size: 0.85rem;
        }

        td {
            padding: 15px 20px;
            background: #f8fafc;
            vertical-align: middle;
        }

        td:first-child {
            border-radius: 20px 0 0 20px;
        }

        td:last-child {
            border-radius: 0 20px 20px 0;
        }

        .product-img-box {
            width: 55px;
            height: 75px;
            border-radius: 12px;
            overflow: hidden;
            background: #eee;
        }

        .product-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .action-btns a {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin: 0 4px;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            background: white;
        }

        .btn-edit {
            color: #3b82f6;
        }

        .btn-delete {
            color: #ef4444;
        }

        .status-badge {
            background: #f0fdf4;
            color: #166534;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>JOD-JUM</h2>
        <a href="writer_dashboard.php" class="menu-item active">
            <i class="fas fa-th-large"></i> <span>แดชบอร์ด</span>
        </a>
        <a href="upload_sheet.php" class="menu-item">
            <i class="fas fa-file-upload"></i> <span>ลงขายชีทสรุป</span>
        </a>
        <a href="sales_history.php" class="menu-item">
            <i class="fas fa-history"></i> <span>ประวัติยอดขาย</span>
        </a>
        <div style="margin-top: 80px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 25px;">
            <p style="font-size: 0.75rem; color: #64748b; margin-bottom: 15px;">SYSTEM</p>
            <a href="index.php" class="menu-item">
                <i class="fas fa-store"></i> <span>หน้าหลัก</span>
            </a>
            <a href="logout.php" class="menu-item" style="color: #f87171;">
                <i class="fas fa-sign-out-alt"></i> <span>ออกจากระบบ</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-flex">
            <div>
                <h1 style="margin:0;">สวัสดี, <span
                        style="color:var(--primary-pink);"><?= htmlspecialchars($penName) ?></span> ✨</h1>
                <p style="color: #64748b;">จัดการผลงานและติดตามความสำเร็จของคุณ</p>
            </div>
            <a href="upload_sheet.php" class="btn-add">
                <i class="fas fa-plus-circle"></i> เพิ่มผลงานใหม่
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <small style="color: #94a3b8;">ผลงานทั้งหมด</small>
                <h2 style="margin: 10px 0 0;"><?= number_format($totalProducts) ?> รายการ</h2>
            </div>
            <div class="stat-card">
                <small style="color: #94a3b8;">รายได้สะสม</small>
                <h2 style="margin: 10px 0 0; color: var(--primary-pink);">฿<?= number_format($totalEarnings, 2) ?></h2>
            </div>
        </div>

        <div class="sheet-list-container">
            <h2 style="font-size: 1.2rem; margin-bottom: 25px;">
                <i class="fas fa-layer-group" style="color: var(--primary-pink);"></i> คลังผลงานของคุณ
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>ข้อมูลผลงาน</th>
                        <th>ราคา</th>
                        <th>ลงขายเมื่อ</th>
                        <th>สถานะ</th>
                        <th style="text-align: center;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalProducts > 0): ?>
                        <?php while ($row = $productResult->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div class="product-img-box">
                                            <img src="<?= getProductImage($row['cover_image']) ?>"
                                                onerror="this.src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png'">
                                        </div>
                                        <div>
                                            <strong style="display: block;"><?= htmlspecialchars($row['title']) ?></strong>
                                            <small
                                                style="color: #64748b;"><?= htmlspecialchars($row['category'] ?? 'ทั่วไป') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span
                                        style="font-weight: 600; color: var(--primary-pink);">฿<?= number_format($row['price'], 2) ?></span>
                                </td>
                                <td style="color: #64748b; font-size: 0.85rem;">
                                    <?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td><span class="status-badge">ออนไลน์</span></td>
                                <td class="action-btns" style="text-align: center;">
                                    <a href="edit_sheet.php?id=<?= $row['product_id'] ?>" class="btn-edit"><i
                                            class="fas fa-pencil-alt"></i></a>
                                    <a href="delete_sheet.php?id=<?= $row['product_id'] ?>" class="btn-delete"
                                        onclick="return confirm('ลบผลงานนี้หรือไม่?')"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 80px 0;">
                                <i class="fas fa-folder-open fa-3x" style="opacity: 0.1; margin-bottom: 15px;"></i>
                                <p style="color: #94a3b8;">ยังไม่มีผลงานในระบบ เริ่มต้นลงผลงานชิ้นแรกเลย!</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>