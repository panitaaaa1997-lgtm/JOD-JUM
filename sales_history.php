<?php
session_start();
require_once 'config.php';

// 1. ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = (int) $_SESSION['user_id'];

// 2. ดึงข้อมูลประวัติการขาย (JOIN เพื่อเอาชื่อสินค้าและชื่อผู้ซื้อ)
$sql = "SELECT sh.*, s.title, s.cover_image, u.firstname as buyer_name 
        FROM sales_history sh
        JOIN seller s ON sh.product_id = s.product_id
        JOIN users u ON sh.buyer_id = u.user_id
        WHERE sh.seller_id = ?
        ORDER BY sh.sale_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติยอดขาย - Jod-Jum</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #ff4d8d;
            --primary-light: #ff85b3;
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

        /* --- Sidebar Style (คงความสวยงามแบบเดิม) --- */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1c2533 0%, #2c3a4e 100%);
            min-height: 100vh;
            color: white;
            padding: 40px 20px;
            position: fixed;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .sidebar h2 {
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--primary-pink), #4facfe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 50px;
            letter-spacing: 2px;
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

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            transform: translateX(5px);
        }

        .menu-item.active {
            background: var(--primary-pink);
            color: white;
            box-shadow: 0 10px 20px rgba(255, 77, 141, 0.3);
        }

        /* --- Main Content --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px 60px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .history-card {
            background: white;
            padding: 30px;
            border-radius: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.03);
        }

        /* --- Table Styling --- */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        th {
            text-align: left;
            padding: 0 25px;
            color: #94a3b8;
            font-weight: 400;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 20px 25px;
            background: #f8fafc;
            border: none;
            transition: var(--transition);
        }

        tr:hover td {
            background: #fff;
            transform: scale(1.01);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.02);
        }

        td:first-child {
            border-radius: 25px 0 0 25px;
        }

        td:last-child {
            border-radius: 0 25px 25px 0;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-img {
            width: 50px;
            height: 65px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .buyer-tag {
            background: #f1f5f9;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .price-text {
            font-weight: 600;
            color: var(--primary-pink);
            font-size: 1.1rem;
        }

        .badge-payment {
            padding: 8px 16px;
            border-radius: 14px;
            font-size: 0.8rem;
            font-weight: 500;
            text-align: center;
        }

        .bg-promptpay {
            background: #e0f2fe;
            color: #0369a1;
        }

        .bg-truemoney {
            background: #fff7ed;
            color: #9a3412;
        }

        .bg-bank {
            background: #f0fdf4;
            color: #166534;
        }

        .date-text {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 0;
            color: #cbd5e1;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>JOD-JUM</h2>
        <a href="writer_dashboard.php" class="menu-item">
            <i class="fas fa-th-large"></i> แดชบอร์ด
        </a>
        <a href="upload_sheet.php" class="menu-item">
            <i class="fas fa-file-upload"></i> ลงขายชีทสรุป
        </a>
        <a href="sales_history.php" class="menu-item active">
            <i class="fas fa-history"></i> ประวัติยอดขาย
        </a>
        <div style="margin-top: 100px;">
            <a href="index.php" class="menu-item"><i class="fas fa-store"></i> หน้าหลัก</a>
            <a href="logout.php" class="menu-item" style="color: #f87171;"><i class="fas fa-sign-out-alt"></i>
                ออกจากระบบ</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <div>
                <h1 style="margin:0;">ประวัติยอดขาย 💰</h1>
                <p style="color: #64748b; margin-top: 5px;">ติดตามรายได้และการเติบโตของคุณที่นี่</p>
            </div>
            <div
                style="background: white; padding: 15px 25px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.02);">
                <span style="color: #94a3b8; font-size: 0.9rem;">ยอดขายทั้งหมด: </span>
                <span
                    style="color: var(--primary-pink); font-weight: 600; font-size: 1.2rem;">฿<?= number_format($result->num_rows * 50, 2) ?></span>
            </div>
        </div>

        <div class="history-card">
            <table>
                <thead>
                    <tr>
                        <th>สินค้าที่ขายได้</th>
                        <th>ผู้ซื้อ</th>
                        <th>จำนวนเงิน</th>
                        <th>ช่องทาง</th>
                        <th>วัน-เวลา</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()):
                            // จัดการรูปภาพหน้าปก
                            $img_src = 'https://via.placeholder.com/50x65';
                            if (!empty($row['cover_image'])) {
                                $img_src = (strlen($row['cover_image']) > 500)
                                    ? 'data:image/jpeg;base64,' . base64_encode($row['cover_image'])
                                    : "uploads/covers/" . $row['cover_image'];
                            }

                            // จัดการสี Badge ตามการชำระเงิน
                            $pay_class = 'bg-bank';
                            $pay_text = 'โอนเงิน';
                            if ($row['payment_method'] == 'qr_promptpay') {
                                $pay_class = 'bg-promptpay';
                                $pay_text = 'PromptPay';
                            }
                            if ($row['payment_method'] == 'truemoney') {
                                $pay_class = 'bg-truemoney';
                                $pay_text = 'TrueMoney';
                            }
                            ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="<?= $img_src ?>" class="product-img"
                                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png'">
                                        <strong style="font-size: 0.95rem;"><?= htmlspecialchars($row['title']) ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="buyer-tag">
                                        <i class="fas fa-user-circle"></i> <?= htmlspecialchars($row['buyer_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="price-text">฿<?= number_format($row['amount'], 2) ?></span>
                                </td>
                                <td>
                                    <span class="badge-payment <?= $pay_class ?>">
                                        <?= $pay_text ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="date-text">
                                        <i class="far fa-calendar-alt"></i>
                                        <?= date('d/m/Y', strtotime($row['sale_date'])) ?><br>
                                        <i class="far fa-clock"></i> <?= date('H:i', strtotime($row['sale_date'])) ?> น.
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-receipt"></i>
                                    <h3>ยังไม่มีประวัติยอดขาย</h3>
                                    <p>เริ่มอัปโหลดผลงานชิ้นแรกเพื่อสร้างรายได้กันเลย!</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>