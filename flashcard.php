<?php
session_start(); // เริ่มต้นระบบ Session เพื่อให้ Navbar แสดงผลเหมือนหน้าหลัก
require_once  "partials/header.php";
?>
    <style>
        /* --- Flashcard Logic & UI --- */
        .content-section {
            padding: 80px 8%;
            text-align: center;
            min-height: 80vh;
        }

        .flashcard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        /* เอฟเฟกต์การพลิกการ์ด 3D */
        .card-container {
            perspective: 1000px;
            height: 350px;
            cursor: pointer;
        }

        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
        }

        .card-container:hover .card-inner.flipped,
        .card-inner.is-flipped {
            transform: rotateY(180deg);
        }

        .card-front,
        .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            border-radius: 32px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .card-front {
            background: white;
            color: var(--dark-text);
        }

        .card-front i {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, var(--primary-pink), var(--primary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-back {
            background: linear-gradient(135deg, #ff4d8d 0%, #ff85b3 100%);
            color: white;
            transform: rotateY(180deg);
        }

        .card-back p {
            font-size: 1.2rem;
            line-height: 1.6;
            font-weight: 300;
        }

        /* --- Footer (Copy จากหน้าแรก) --- */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 80px 10% 40px;
            border-radius: 50px 50px 0 0;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
        }

        .footer-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-pink);
            text-decoration: none;
        }

        .footer-links a {
            color: #aaa;
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            transition: 0.3s;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <section class="content-section">
        <div data-aos="fade-up">
            <h1 style="font-size: 2.5rem; letter-spacing: -1px;">คลัง <span
                    style="color: var(--primary-pink);">Flashcards</span></h1>
            <p style="color: var(--gray-text);">แตะที่การ์ดเพื่อดูคำเฉลย หรือทบทวนความจำ</p>
        </div>

        <div class="flashcard-grid">
            <div class="card-container" data-aos="zoom-in"
                onclick="this.querySelector('.card-inner').classList.toggle('is-flipped')">
                <div class="card-inner">
                    <div class="card-front">
                        <i class="fas fa-dna"></i>
                        <h3 style="margin: 0;">Mitochondria</h3>
                        <p style="font-size: 0.9rem; color: #aaa; margin-top: 15px;">คลิกเพื่อดูคำตอบ</p>
                    </div>
                    <div class="card-back">
                        <h3>คำตอบ:</h3>
                        <p>"แหล่งผลิตพลังงานของเซลล์ (Powerhouse of the Cell) ทำหน้าที่สร้าง ATP"</p>
                    </div>
                </div>
            </div>

            <div class="card-container" data-aos="zoom-in" data-aos-delay="100"
                onclick="this.querySelector('.card-inner').classList.toggle('is-flipped')">
                <div class="card-inner">
                    <div class="card-front">
                        <i class="fas fa-language"></i>
                        <h3 style="margin: 0;">Ephemeral</h3>
                        <p style="font-size: 0.9rem; color: #aaa; margin-top: 15px;">คลิกเพื่อดูคำตอบ</p>
                    </div>
                    <div class="card-back">
                        <h3>คำตอบ:</h3>
                        <p>"ซึ่งคงอยู่เพียงชั่วคราว, มีอายุสั้น, ไม่จีรังยั่งยืน"</p>
                    </div>
                </div>
            </div>

            <div class="card-container" data-aos="zoom-in" data-aos-delay="200"
                onclick="this.querySelector('.card-inner').classList.toggle('is-flipped')">
                <div class="card-inner">
                    <div class="card-front">
                        <i class="fas fa-atom"></i>
                        <h3 style="margin: 0;">Isotope</h3>
                        <p style="font-size: 0.9rem; color: #aaa; margin-top: 15px;">คลิกเพื่อดูคำตอบ</p>
                    </div>
                    <div class="card-back">
                        <h3>คำตอบ:</h3>
                        <p>"ธาตุชนิดเดียวกันที่มีจำนวนโปรตอนเท่ากัน แต่จำนวนนิวตรอนต่างกัน"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <a href="#" class="footer-logo">sheetly</a>
                <p style="color: #777; line-height: 1.6; margin-top: 15px;">
                    เรามุ่งมั่นสร้างสรรค์สังคมแห่งการแบ่งปันความรู้ เพื่อการศึกษาไทยที่เข้าถึงง่าย</p>
            </div>
            <div class="footer-links">
                <h4>สำรวจ</h4>
                <a href="#">ชีทเรียนทั้งหมด</a>
                <a href="#">แฟลชการ์ด</a>
            </div>
            <div class="footer-links">
                <h4>บริการ</h4>
                <a href="#">คำถามที่พบบ่อย</a>
                <a href="#">ติดต่อเรา</a>
            </div>
            <div class="footer-links">
                <h4>ทางกฎหมาย</h4>
                <a href="#">นโยบายความเป็นส่วนตัว</a>
            </div>
        </div>
        <div
            style="border-top: 1px solid #333; padding-top: 30px; text-align: center; color: #555; font-size: 0.85rem; margin-top: 40px;">
            &copy; 2024 Sheetly Learning Platform. All rights reserved.
        </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Dropdown Logic
        const userBtn = document.getElementById('userBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userBtn) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('active');
            });
            document.addEventListener('click', () => {
                userDropdown.classList.remove('active');
            });
        }
    </script>
</body>

</html>