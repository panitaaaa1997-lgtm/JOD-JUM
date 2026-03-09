<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "partials/header.php";
?>
<head>
    <style>
        /* --- Glowing Button Effect --- */
        .btn-glow {
            text-decoration: none;
            background: var(--dark);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-glow:hover {
            background: var(--primary-pink);
            box-shadow: var(--glow-pink);
            transform: translateY(-2px);
            color: #fff;
        }

        /* --- Header Section --- */
        .header-section {
            text-align: center;
            padding: 120px 20px 20px;
        }

        .header-section h1 {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            margin-top: 20px;
        }

        /* --- Team Grid (ปรับปรุงสำหรับ 5 คน) --- */
        .team-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 40px 20px 100px;
        }

        .team-card {
            background: #fff;
            flex: 1 1 300px;
            max-width: 320px;
            padding: 40px 25px;
            border-radius: 40px;
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);
            position: relative;
        }

        .team-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(255, 77, 141, 0.15);
            border-color: var(--primary-pink);
        }

        /* --- รูปภาพแบบเรืองแสง --- */
        .img-box {
            width: 150px;
            height: 150px;
            margin: 0 auto 25px;
            border-radius: 50%;
            padding: 5px;
            background: #eee;
            transition: var(--transition);
            position: relative;
        }

        .team-card:hover .img-box {
            background: linear-gradient(45deg, var(--primary-pink), var(--primary-blue));
            box-shadow: 0 0 20px rgba(255, 77, 141, 0.4);
        }

        .img-box img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
        }

        .team-card h3 {
            font-weight: 700;
            margin: 10px 0 5px;
            font-size: 1.3rem;
        }

        .team-card p {
            color: var(--primary-pink);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        /* Social Icons */
        .social-links a {
            width: 35px;
            height: 35px;
            background: #f8f9fa;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #555;
            transition: 0.3s;
            margin: 0 5px;
            text-decoration: none;
        }

        .social-links a:hover {
            background: var(--primary-pink);
            color: #fff;
            box-shadow: 0 5px 10px rgba(255, 77, 141, 0.3);
        }
    </style>
</head>

<body>

    <section class="header-section animate__animated animate__fadeIn">
        <span
            style="color: var(--primary-pink); font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; background: rgba(255, 77, 141, 0.1); padding: 8px 20px; border-radius: 50px;">The
            Creators</span>
        <h1>ทีมผู้บริหารและผู้ก่อตั้ง</h1>
        <p style="color: #666; max-width: 600px; margin: 20px auto 40px; font-size: 1.1rem;">
            เราคือกลุ่มเพื่อนที่เชื่อว่าความรู้ควรเข้าถึงง่ายและสนุก Jod-Jum
            จึงเกิดขึ้นมาเพื่อเปลี่ยนโลกการเรียนของทุกคน
        </p>
    </section>

    <div class="team-container">
        <?php
        $members = [
            ['name' => 'Tinnapat S.', 'pos' => 'CEO & CTO, ผู้ก่อตั้ง', 'img' => 'https://www.instagram.com/kariinasq_/'],
            ['name' => 'Weerapat L.', 'pos' => 'COO, ผู้ร่วมก่อตั้ง', 'img' => 'https://via.placeholder.com/200/4facfe/ffffff?text=WL'],
            ['name' => 'Natchaya W.', 'pos' => 'CMO, ผู้ร่วมก่อตั้ง', 'img' => 'https://via.placeholder.com/200/ff85a1/ffffff?text=NW'],
            ['name' => 'Chaiwat K.', 'pos' => 'CFO, ผู้ร่วมก่อตั้ง', 'img' => 'https://via.placeholder.com/200/1a1a1a/ffffff?text=CK'],
            ['name' => 'Supanat P.', 'pos' => 'Creative Director, ผู้ร่วมก่อตั้ง', 'img' => 'https://via.placeholder.com/200/ffd32a/ffffff?text=SP'],
        ];
        foreach ($members as $index => $m): ?>
            <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: <?= $index * 0.1 ?>s;">
                <div class="img-box">
                    <img src="<?= $m['img'] ?>" alt="<?= $m['name'] ?>">
                </div>
                <h3><?= $m['name'] ?></h3>
                <p><?= $m['pos'] ?></p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <script>
        const userBtn = document.getElementById('userBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userBtn && userDropdown) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('active');
            });
            document.addEventListener('click', () => userDropdown.classList.remove('active'));
        }
    </script>

    <?php require_once __DIR__ . "/partials/footer.php"; ?>