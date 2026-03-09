<?php
// 1. Database & Configuration
require_once "config.php";

if (session_status() === PHP_SESSION_NONE)
    session_start();

if (!defined('BASE_URL')) {
    $scriptName = $_SERVER['SCRIPT_NAME'];
    $projectDir = '/' . explode('/', trim($scriptName, '/'))[0] . '/';
    define('BASE_URL', $projectDir);
}

// 2. ดึงข้อมูลรีวิว (ดึงออกมาทั้งหมดเพื่อให้เลื่อนวนได้ไม่สะดุด)
$query = "SELECT r.rating, r.comment, r.created_at, u.firstname, s.title AS product_title
          FROM reviews r
          JOIN users u ON r.user_id = u.user_id
          JOIN seller s ON r.product_id = s.product_id
          ORDER BY r.created_at DESC";

$revStmt = mysqli_prepare($conn, $query);
mysqli_stmt_execute($revStmt);
$revRes = mysqli_stmt_get_result($revStmt);
$reviews = mysqli_fetch_all($revRes, MYSQLI_ASSOC);

$pageTitle = "Jod-Jum | แหล่งรวมสรุปคุณภาพ";

require_once __DIR__ . "/partials/header.php";
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    /* --- GLOBAL & DECOR --- */
    body {
        overflow-x: hidden;
        background: #ffffff;
    }

    .bg-gradient-blur {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
    }

    .shape-1 {
        position: absolute;
        top: -10%;
        right: -5%;
        width: 500px;
        height: 500px;
        background: rgba(255, 77, 141, 0.1);
        filter: blur(100px);
        border-radius: 50%;
    }

    .shape-2 {
        position: absolute;
        bottom: 10%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: rgba(79, 172, 254, 0.1);
        filter: blur(100px);
        border-radius: 50%;
    }

    /* --- HERO SECTION --- */
    .hero {
        text-align: center;
        padding: 100px 20px 60px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .hero-tag {
        background: #fff0f5;
        color: var(--primary-pink);
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 25px;
        border: 1px solid rgba(255, 77, 141, 0.2);
    }

    .hero-title {
        font-size: clamp(2.5rem, 7vw, 4.5rem);
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 25px;
        letter-spacing: -2px;
        color: #1a1a1a;
    }

    .hero-subtitle {
        color: #666;
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto 40px;
        line-height: 1.6;
    }

    .btn-main {
        padding: 18px 45px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 20px;
        background: var(--accent-gradient);
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 10px 25px rgba(255, 77, 141, 0.3);
    }

    .ipad-frame {
        width: 100%;
        max-width: 950px;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 50px 100px rgba(0, 0, 0, 0.12);
        transition: var(--transition);
        margin: 60px auto;
        transform: perspective(1500px) rotateX(8deg);
    }

    .ipad-frame:hover {
        transform: perspective(1500px) rotateX(0deg) scale(1.02);
    }

    .ipad-frame img {
        width: 100%;
        display: block;
    }

    /* --- STATS --- */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        padding: 100px 10%;
        text-align: center;
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(5px);
        gap: 20px;
    }

    .stat-number-group {
        display: flex;
        align-items: baseline;
        justify-content: center;
        background: var(--accent-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }

    .stat-num {
        font-size: 4rem;
        margin: 0;
    }

    .stat-plus {
        font-size: 2.5rem;
        margin-left: 5px;
    }

    /* --- REVIEWS AUTO-SCROLL (สายพาน) --- */
    .section-title {
        text-align: center;
        margin-top: 120px;
        font-size: 2.5rem;
        font-weight: 700;
    }

    .reviewSwiper {
        width: 100%;
        padding: 40px 0;
    }

    /* หัวใจสำคัญ: ทำให้ไหลต่อเนื่องแบบ Linear */
    .reviewSwiper .swiper-wrapper {
        transition-timing-function: linear !important;
    }

    .review-card {
        background: rgba(255, 255, 255, 0.7);
        padding: 40px;
        border-radius: 35px;
        border: 1px solid rgba(255, 255, 255, 1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);
        height: 100%;
        margin: 0 10px;
    }

    /* --- RESPONSIVE ADJUSTMENTS --- */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 3rem;
            /* ปรับขนาดฟอนต์หัวข้อบนแท็บเล็ต */
        }

        .ipad-frame {
            transform: perspective(1500px) rotateX(0deg);
            /* เอาการเอียงออกบนจอน้อย */
            margin: 40px auto;
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 80px 15px 40px;
        }

        .hero-title {
            font-size: 2.2rem;
            letter-spacing: -1px;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .stat-num {
            font-size: 3rem;
            /* ลดขนาดตัวเลขสถิติ */
        }

        .stats-container {
            padding: 60px 5%;
            gap: 40px;
        }

        .btn-main {
            width: 100%;
            /* ปุ่มเต็มจอในมือถือ */
            justify-content: center;
        }
    }

    /* เพิ่มเติม: ทำให้ Swiper สไลด์ไหลลื่นขึ้น */
    .swiper-slide {
        height: auto;
        /* ให้ card สูงเท่ากัน */
        width: 320px;
        /* ขนาดการ์ดรีวิวพอเหมาะ */
    }
</style>

<div class="bg-gradient-blur">
    <div class="shape-1"></div>
    <div class="shape-2"></div>
</div>

<main>
    <section class="hero" data-aos="zoom-out">
        <div class="hero-tag">✨ แพลตฟอร์มสรุปบทเรียนอันดับ 1</div>
        <h1 class="hero-title">อัปเกรดการเรียนให้เป็น <br>
            <span style="color: var(--primary-pink);">เรื่องสนุก</span> และ <span
                style="color: var(--primary-blue);">ง่ายขึ้น</span>
        </h1>
        <p class="hero-subtitle">เปลี่ยนการอ่านหนังสือที่แสนน่าเบื่อ ให้เป็นการสรุปที่เข้าใจง่าย คัดเนื้อๆ เน้นๆ</p>
        <div class="hero-btns">
            <a href="shop/Category.php" class="btn-main"><i class="fas fa-rocket"></i> เลือกซื้อชีทได้เล๊ย!</a>
        </div>
        <div class="ipad-frame" data-aos="fade-up">
            <img src="ปก.png" alt="Sheet Preview">
        </div>
    </section>

    <section class="stats-container">
        <div class="stat-item">
            <div class="stat-number-group">
                <h2 class="stat-num" data-target="50">0</h2><span class="stat-plus">+</span>
            </div>
            <p>สรุปเนื้อหาคุณภาพ</p>
        </div>
        <div class="stat-item">
            <div class="stat-number-group">
                <h2 class="stat-num" data-target="25000">0</h2><span class="stat-plus">+</span>
            </div>
            <p>ยอดผู้ใช้งานทั้งหมด</p>
        </div>
        <div class="stat-item">
            <div class="stat-number-group">
                <h2 class="stat-num" data-target="950">0</h2><span class="stat-plus">+</span>
            </div>
            <p>รีวิวจากผู้เรียนจริง</p>
        </div>
    </section>

    <h2 class="section-title" data-aos="fade-up">รีวิวจากเพื่อนๆ <span style="color:var(--primary-pink)">Jod-Jum</span>
    </h2>

    <section class="swiper reviewSwiper">
        <div class="swiper-wrapper">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $r): ?>
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div style="color: #ffcc00; margin-bottom:15px;">
                                <?php for ($i = 1; $i <= 5; $i++)
                                    echo ($i <= $r['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star" style="opacity:0.3"></i>'; ?>
                            </div>
                            <p style="font-style:italic; color:#444;">"<?= htmlspecialchars($r['comment']) ?>"</p>
                            <div style="display:flex; align-items:center; gap:15px; margin-top:20px;">
                                <div
                                    style="width:40px; height:40px; border-radius:50%; background: var(--accent-gradient); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold;">
                                    <?= mb_substr($r['firstname'], 0, 1) ?>
                                </div>
                                <div>
                                    <div style="font-weight:600;"><?= htmlspecialchars($r['firstname']) ?></div>
                                    <div style="font-size:0.75rem; color:#aaa;"><?= htmlspecialchars($r['product_title']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // 1. Swiper Slider สำหรับรีวิว (ไหลแบบสายพาน Linear)
    const swiper = new Swiper('.reviewSwiper', {
        loop: true,
        grabCursor: true,
        spaceBetween: 20,
        centeredSlides: true,
        slidesPerView: 'auto',
        speed: 5000, // ความเร็วในการไหล
        autoplay: {
            delay: 1,
            disableOnInteraction: false,
        },
    });

    // 2. ระบบตัวเลขวิ่ง (Counter Animation)
    const counters = document.querySelectorAll('.stat-num');
    const speed = 200;

    const startCounters = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });
    };

    // ตรวจจับเมื่อเลื่อนมาถึง Section Stats แล้วค่อยเริ่มนับตัวเลข
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            startCounters();
            observer.unobserve(entries[0].target);
        }
    }, { threshold: 0.5 });

    observer.observe(document.querySelector('.stats-container'));
</script>
<?php require_once __DIR__ . "/partials/footer.php"; ?>