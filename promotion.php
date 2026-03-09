<?php
require_once "config.php";
require_once "partials/header.php";

// ==========================================
// 1. ฟังก์ชันคำนวณส่วนลด (Business Logic)
// ==========================================
if (!function_exists('apply_all_discounts')) {
    function apply_all_discounts($subtotal, $total_qty, $coupon_code = '')
    {
        $valid_coupons = ['HEART10' => 0.10, 'STUDY99' => 0.09]; // เพิ่มคูปองสายมู 9%

        $volume_discount = 0;
        $coupon_discount = 0;

        // ส่วนลดตามจำนวน (Volume Discount) - ยิ่งซื้อเยอะยิ่งคุ้ม
        if ($total_qty >= 5) {
            $volume_discount = $subtotal * 0.15; // 5 เล่มขึ้นไปลด 15%
        } elseif ($total_qty >= 3) {
            $volume_discount = $subtotal * 0.05; // 3 เล่มลด 5%
        }

        // ส่วนลดจากคูปอง (Coupon)
        $coupon_code = strtoupper(trim($coupon_code));
        if (isset($valid_coupons[$coupon_code])) {
            $remaining = $subtotal - $volume_discount;
            $coupon_discount = $remaining * $valid_coupons[$coupon_code];
        }

        $total_discount = $volume_discount + $coupon_discount;
        return [
            'total_discount' => $total_discount,
            'final_total' => max(0, $subtotal - $total_discount),
            'has_volume' => $volume_discount > 0
        ];
    }
}

// ==========================================
// 2. ดึงข้อมูลโปรโมชั่นจาก Database
// ==========================================
$sql_promo = "SELECT * FROM promotions 
              WHERE is_active = 1 
              AND (NOW() BETWEEN start_date AND end_date) 
              LIMIT 1";
$res_promo = mysqli_query($conn, $sql_promo);
$promo = mysqli_fetch_assoc($res_promo);

if (!$promo) {
    echo "<div class='promo-container' style='padding:100px;'><h1>🏮 ขณะนี้ยังไม่มีโปรโมชั่นใหม่</h1><p>โปรดติดตามกิจกรรมเร็วๆ นี้</p></div>";
    include "partials/footer.php";
    exit;
}

$promo_id = $promo['promo_id'];
$discount_percent = $promo['discount_percent'];
$bundle_qty = $promo['bundle_qty'];
$end_date = $promo['end_date']; // สำหรับ Countdown
$price_per_book = 150;

// ดึงหมวดหมู่
$sql_cats = "SELECT category_name FROM promotion_items WHERE promo_id = '$promo_id' GROUP BY category_name";
$res_cats = mysqli_query($conn, $sql_cats);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700;800&display=swap');

    :root {
        --p-pink: #ff4d8d;
        --p-dark: #2d3436;
        --grad: linear-gradient(135deg, #ff4d8d 0%, #ff85b3 100%);
    }

    .promo-body {
        background: #fffafb;
        font-family: 'Kanit', sans-serif;
        padding-bottom: 100px;
    }

    .promo-header {
        padding: 60px 10% 40px;
        text-align: center;
        background: white;
        border-bottom: 1px solid #eee;
    }

    /* Countdown Styling */
    .timer-container {
        display: inline-flex;
        gap: 15px;
        margin-top: 20px;
        background: var(--p-dark);
        padding: 15px 30px;
        border-radius: 50px;
        color: white;
    }

    .timer-unit {
        font-size: 1.5rem;
        font-weight: 800;
        color: #ffeb3b;
    }

    .timer-label {
        font-size: 0.7rem;
        color: #ccc;
        text-transform: uppercase;
    }

    .bundle-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        padding: 50px 10%;
    }

    .card-bundle {
        background: #fff;
        border-radius: 30px;
        padding: 40px;
        border: 2px solid #ffeef3;
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-align: center;
    }

    .card-bundle:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(255, 77, 141, 0.2);
        border-color: var(--p-pink);
    }

    .badge-sale {
        position: absolute;
        top: 25px;
        right: -35px;
        background: #ff416c;
        color: #fff;
        padding: 5px 45px;
        transform: rotate(45deg);
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .price-tag {
        color: var(--p-pink);
        font-size: 3rem;
        font-weight: 800;
        margin: 15px 0;
    }

    .original-price {
        font-size: 1.3rem;
        color: #bbb;
        text-decoration: line-through;
        margin-right: 10px;
        font-weight: 300;
    }

    .btn-promo {
        background: var(--grad);
        color: #fff;
        padding: 20px;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(255, 77, 141, 0.3);
    }

    .btn-promo:hover {
        filter: brightness(1.1);
        transform: scale(1.03);
    }

    .exclusive-tag {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 8px 15px;
        border-radius: 10px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 15px;
    }
</style>

<div class="promo-body">
    <div class="promo-header">
        <span class="exclusive-tag">✨ โปรสายแบก: The Carry Bundle</span>
        <h1 style="font-size: 3.5rem; font-weight: 800; margin: 0; color: var(--p-dark);">
            🔥 <?= htmlspecialchars($promo['promo_name']) ?>
        </h1>
        <p style="color: #666; font-size: 1.2rem; margin-top: 10px;">
            กวาดให้เรียบยกหมวด <?= $bundle_qty ?> เล่ม รับส่วนลดแรงสุดขีด <b><?= $discount_percent ?>%</b>
        </p>

        <div class="timer-container">
            <div><span class="timer-unit" id="days">00</span>
                <div class="timer-label">Days</div>
            </div>
            <div><span class="timer-unit" id="hours">00</span>
                <div class="timer-label">Hrs</div>
            </div>
            <div><span class="timer-unit" id="mins">00</span>
                <div class="timer-label">Min</div>
            </div>
            <div><span class="timer-unit" id="secs">00</span>
                <div class="timer-label">Sec</div>
            </div>
        </div>
    </div>

    <div class="bundle-grid">
        <?php while ($cat = mysqli_fetch_assoc($res_cats)):
            $subtotal = $price_per_book * $bundle_qty;
            $res = apply_all_discounts($subtotal, $bundle_qty);
            $final_price = $subtotal - ($subtotal * $discount_percent / 100);
            ?>
            <div class="card-bundle">
                <div class="badge-sale">ลดโหด <?= number_format($discount_percent) ?>%</div>
                <div style="font-size: 4.5rem; margin-bottom: 15px;">🎒</div>

                <h3 style="font-size: 1.6rem; margin-bottom: 5px;">เซตสรุปหมวด
                    <?= htmlspecialchars($cat['category_name']) ?></h3>
                <p style="color: #999;">จัดเต็มชุดใหญ่ <?= $bundle_qty ?> เล่ม (ครบทุกหัวข้อสอบ)</p>

                <div class="price-tag">
                    <span class="original-price">฿<?= number_format($subtotal) ?></span>
                    ฿<?= number_format($final_price) ?>
                </div>

                <form action="cart_action.php" method="POST">
                    <input type="hidden" name="promo_id" value="<?= $promo_id ?>">
                    <input type="hidden" name="item_name"
                        value="Carry Bundle: <?= htmlspecialchars($cat['category_name']) ?>">
                    <input type="hidden" name="price" value="<?= $final_price ?>">
                    <input type="hidden" name="action" value="add_bundle">
                    <button type="submit" class="btn-promo">จองสิทธิ์ด่วน!</button>
                </form>

                <div style="margin-top: 20px;">
                    <?php if ($res['has_volume']): ?>
                        <span style="color: #2ecc71; font-size: 0.9rem;">✔️ ปลดล็อกราคาพิเศษสำหรับตี้เรียนแล้ว</span>
                    <?php else: ?>
                        <span style="color: #636e72; font-size: 0.85rem;">💡 ชวนเพื่อนซื้อเพิ่ม 3 เล่มขึ้นไป ลดเพิ่มอีก
                            5%!</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
    // Countdown Logic
    const countDownDate = new Date("<?= $end_date ?>").getTime();

    const x = setInterval(function () {
        const now = new Date().getTime();
        const distance = countDownDate - now;

        document.getElementById("days").innerHTML = Math.floor(distance / (1000 * 60 * 60 * 24));
        document.getElementById("hours").innerHTML = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        document.getElementById("mins").innerHTML = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        document.getElementById("secs").innerHTML = Math.floor((distance % (1000 * 60)) / 1000);

        if (distance < 0) {
            clearInterval(x);
            document.querySelector(".timer-container").innerHTML = "EXPIRED";
        }
    }, 1000);
</script>

<?php include "partials/footer.php"; ?>