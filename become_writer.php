<?php
session_start();
require_once 'config.php';
require_once __DIR__ . "/partials/header.php";
// 1. ตรวจสอบสถานะการเข้าสู่ระบบและข้อมูลพื้นฐาน
$isLoggedIn = isset($_SESSION['user_id']);
$userFirstName = $isLoggedIn ? ($_SESSION['firstname'] ?? $_SESSION['user_name'] ?? 'ผู้ใช้งาน') : '';
$uid = $isLoggedIn ? $_SESSION['user_id'] : null;

// 2. ตรวจสอบว่าเป็นนักเขียนอยู่แล้วหรือไม่
$isWriter = false;
if ($isLoggedIn) {
    $checkWriter = mysqli_query($conn, "SELECT author_id FROM writer WHERE user_id = '$uid'");
    if (mysqli_num_rows($checkWriter) > 0) {
        $isWriter = true;
    }
}

// 3. จัดการการสมัครนักเขียน (เมื่อกดปุ่ม register_writer)
if (isset($_POST['register_writer'])) {
    if (!$isLoggedIn) {
        echo "<script>alert('กรุณาเข้าสู่ระบบก่อนสมัคร'); window.location='login.html';</script>";
        exit();
    }

    $pen_name = mysqli_real_escape_string($conn, $_POST['pen_name']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_line']);

    // บันทึกลงตาราง writer
    $sql = "INSERT INTO writer (user_id, pen_name, bio, profile_img, contact_line, created_at) 
            VALUES ('$uid', '$pen_name', '$bio', 'default_author.png', '$contact', NOW())";

    if (mysqli_query($conn, $sql)) {
        // อัปเดตบทบาทในตาราง users
        mysqli_query($conn, "UPDATE users SET role = 'admin' WHERE user_id = '$uid'");

        // อัปเดต Session ทันทีเพื่อให้หน้าหลักรับรู้สถานะใหม่
        $_SESSION['role'] = 'admin';

        echo "<script>alert('ยินดีต้อนรับนักเขียนคนใหม่! เริ่มต้นแบ่งปันผลงานได้เลย'); window.location='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่');</script>";
    }
}

?>
    <style>
        :root {
            --primary-color: #ff4d8d;
            --primary-light: #ff85b3;
            --secondary-color: #1c2533;
            --accent-blue: #4facfe;
            --bg-gradient: linear-gradient(135deg, #fff5f8 0%, #eef6ff 100%);
            --glass: rgba(255, 255, 255, 0.9);
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 120px 20px;
        }

        .form-card {
            background: var(--glass);
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: transform 0.3s ease;
        }

        .icon-box i {
            transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .form-card:hover .icon-box i {
            transform: scale(1.2) rotate(10deg);
            color: var(--accent-blue);
        }

        h2 {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-weight: 300;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #b3b3b3;
            transition: 0.3s;
        }

        input,
        textarea {
            width: 85%;
            padding: 16px 20px 16px 55px;
            background: rgba(240, 244, 249, 0.8);
            border: 2px solid transparent;
            border-radius: 20px;
            font-family: 'Kanit';
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus,
        textarea:focus {
            background: white;
            border-color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(255, 77, 141, 0.1);
            outline: none;
        }

        input:focus+i {
            color: var(--primary-color);
        }

        .btn-reg {
            width: 100%;
            padding: 18px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(28, 37, 51, 0.2);
            text-decoration: none;
        }

        .btn-reg:hover {
            background: var(--primary-color);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px rgba(255, 77, 141, 0.3);
            color: white;
        }

        .btn-dashboard {
            background: linear-gradient(45deg, var(--primary-color), var(--primary-light));
        }

        .already-have {
            margin-top: 25px;
            font-size: 14px;
            color: #888;
        }

        .already-have a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .success-badge {
            display: inline-block;
            padding: 10px 20px;
            background: #e6fffa;
            color: #38b2ac;
            border-radius: 50px;
            font-size: 13px;
            margin-bottom: 20px;
        }
    </style>
    <div class="main-content">
        <div class="form-card" data-aos="zoom-in">
            <?php if ($isWriter): ?>
                <div class="icon-box" style="font-size: 60px; color: var(--primary-color); margin-bottom: 20px;">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="success-badge">บัญชีนักเขียนได้รับการอนุมัติแล้ว</div>
                <h2>ยินดีต้อนรับกลับมา!</h2>
                <p class="subtitle">เริ่มสร้างสรรค์และแชร์ความรู้ของคุณผ่านชีทสรุปคุณภาพได้ทันที</p>

                <a href="writer_dashboard.php" class="btn-reg btn-dashboard">
                    <i class="fas fa-th-large"></i> ไปที่หน้า Dashboard
                </a>
            <?php else: ?>
                <div class="icon-box" style="font-size: 60px; color: var(--primary-color); margin-bottom: 20px;">
                    <i class="fas fa-feather-alt"></i>
                </div>
                <h2>เป็นนักเขียนกับเรา</h2>
                <p class="subtitle">เปลี่ยนสรุปของคุณเป็นรายได้ง่ายๆ เพียงไม่กี่ขั้นตอน</p>

                <form method="POST">
                    <div class="input-group">
                        <i class="fas fa-pen-nib"></i>
                        <input type="text" name="pen_name" placeholder="ตั้งนามปากกาสุดคูลของคุณ" required>
                    </div>

                    <div class="input-group">
                        <i class="fab fa-line"></i>
                        <input type="text" name="contact_line" placeholder="Line ID (สำหรับติดต่อรับเงิน)" required>
                    </div>

                    <div class="input-group">
                        <i class="fas fa-quote-left" style="top: 25px; transform: none;"></i>
                        <textarea name="bio" rows="3" placeholder="แนะนำตัวให้แฟนคลับรู้จักคุณหน่อย..."
                            style="padding-top: 20px;"></textarea>
                    </div>

                    <button type="submit" name="register_writer" class="btn-reg">
                        เริ่มเป็นนักเขียนเลย <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            <?php endif; ?>

            <a href="index.php"
                style="display:inline-block; margin-top:30px; color:#aaa; text-decoration:none; font-size:13px; transition:0.3s;">
                <i class="fas fa-chevron-left"></i> กลับหน้าหลัก
            </a>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
    <?php require_once __DIR__ . "/partials/footer.php"; ?>

