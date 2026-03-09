<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writer Login - Jod-Jum</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        :root {
            --primary-color: #ff4d8d;
            --primary-light: #ff85b3;
            --secondary-color: #1c2533;
            --accent-blue: #4facfe;
            --bg-gradient: linear-gradient(135deg, #fdf2f7 0%, #eef6ff 100%);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background: var(--bg-gradient);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Decoration Shapes - เหมือนหน้า Become a Writer */
        .shape {
            position: absolute;
            filter: blur(60px);
            z-index: -1;
            opacity: 0.4;
            animation: float 10s infinite alternate;
        }

        .shape-1 {
            width: 350px;
            height: 350px;
            background: var(--primary-color);
            top: -100px;
            right: -50px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent-blue);
            bottom: -50px;
            left: -50px;
            animation-delay: 2s;
        }

        @keyframes float {
            from {
                transform: translate(0, 0) rotate(0deg);
            }

            to {
                transform: translate(40px, 60px) rotate(15deg);
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .writer-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--secondary-color);
            color: white;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 13px;
            margin-bottom: 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .writer-badge i {
            color: var(--primary-color);
        }

        h2 {
            color: var(--secondary-color);
            margin: 0 0 10px 0;
            font-weight: 600;
            font-size: 26px;
        }

        p {
            color: #777;
            font-size: 15px;
            margin-bottom: 35px;
            font-weight: 300;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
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

        input {
            width: 100%;
            padding: 16px 20px 16px 55px;
            background: rgba(240, 244, 249, 0.6);
            border: 2px solid transparent;
            border-radius: 20px;
            font-family: 'Kanit';
            font-size: 15px;
            outline: none;
            transition: 0.3s all ease;
        }

        input:focus {
            background: white;
            border-color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(255, 77, 141, 0.08);
        }

        input:focus+i {
            color: var(--primary-color);
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: linear-gradient(45deg, var(--secondary-color), #2c3a4e);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 10px 20px rgba(28, 37, 51, 0.15);
        }

        .btn-login:hover {
            background: linear-gradient(45deg, var(--primary-color), var(--primary-light));
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 77, 141, 0.25);
        }

        .footer-links {
            margin-top: 30px;
            font-size: 14px;
            color: #888;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 25px;
        }

        .footer-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: inline-block;
            margin-top: 15px;
            color: #bbb !important;
            font-size: 13px;
            font-weight: 400 !important;
        }
    </style>
</head>

<body>

    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <div class="login-card" data-aos="fade-up">
        <div class="writer-badge">
            <i class="fas fa-pen-nib"></i> WRITER PANEL
        </div>
        <h2>เข้าสู่ระบบนักเขียน</h2>
        <p>ยินดีต้อนรับกลับมาสร้างสรรค์ผลงานของคุณ</p>

        <form action="writer_login_db.php" method="POST">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="อีเมลประจำตัวนักเขียน" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="รหัสผ่าน" required>
            </div>

            <button type="submit" class="btn-login">
                เข้าสู่ระบบโหมดนักเขียน <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="footer-links">
            ไม่ใช่คนขาย? <a href="login.html">ล็อกอินผู้ใช้ทั่วไป</a><br>
            <a href="index.php" class="back-home">
                <i class="fas fa-chevron-left"></i> กลับหน้าหลัก JOD-JUM
            </a>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>

</html>