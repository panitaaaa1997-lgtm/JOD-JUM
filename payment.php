<?php
require_once "../config.php"; //

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    header("Location: Category.php");
    exit();
}

// ดึงข้อมูลสินค้าที่จะจ่ายเงิน
$sql = "SELECT title, price FROM seller WHERE product_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$product) {
    die("ไม่พบข้อมูลสินค้า");
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ชำระเงิน - Jod-Jum</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .pay-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .price-box {
            background: #fff4f8;
            padding: 20px;
            border-radius: 20px;
            margin: 25px 0;
            border: 2px dashed #ff4d8d;
        }

        .btn-confirm {
            background: #00b894;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .btn-confirm:hover {
            background: #009475;
            transform: scale(1.02);
        }
    </style>
</head>

<body>
    <div class="pay-card">
        <i class="fas fa-wallet" style="font-size: 3rem; color: #ff4d8d;"></i>
        <h2>ยืนยันการชำระเงิน</h2>
        <p style="color: #888;">คุณกำลังสั่งซื้อ:</p>
        <h3 style="margin: 5px 0;"><?= htmlspecialchars($product['title']) ?></h3>

        <div class="price-box">
            <span style="font-size: 0.9rem; color: #ff4d8d;">ยอดชำระทั้งสิ้น</span>
            <div style="font-size: 2.5rem; font-weight: 700; color: #ff4d8d;">
                ฿<?= number_format($product['price'], 2) ?></div>
        </div>

        <form action="process_payment.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <button type="submit" class="btn-confirm">
                <i class="fas fa-check-circle"></i> ยืนยันชำระเงิน (Test)
            </button>
        </form>
        <br>
        <a href="product_detail.php?id=<?= $product_id ?>" style="color: #aaa; text-decoration: none;">ยกเลิกรายการ</a>
    </div>
</body>

</html>