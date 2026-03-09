<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - Sheetly</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #ff4d8d;
            --primary-blue: #4facfe;
            --input-bg: #ffffff;
            --border-color: #e2e8f0;
            --dark-navy: #0f172a;
            --light-gray: #64748b;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            margin: 0;
            font-family: 'Kanit', sans-serif;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: var(--dark-navy);
            overflow-x: hidden;
            position: relative;
        }

        /* --- Background Decoration --- */
        .bg-shape {
            position: absolute;
            z-index: -1;
            filter: blur(80px);
            border-radius: 50%;
            opacity: 0.2;
        }

        .shape-1 {
            width: 450px;
            height: 450px;
            background: var(--primary-pink);
            top: -150px;
            right: -100px;
        }

        .shape-2 {
            width: 350px;
            height: 350px;
            background: var(--primary-blue);
            bottom: -100px;
            left: -100px;
        }

        /* --- Navbar (ปรับปรุงเพื่อจัดกลางเมนู) --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-pink);
            text-decoration: none;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10;
        }

        /* จัดกลุ่มเมนูให้อยู่กึ่งกลางหน้าจอ */
        .nav-links {
            display: flex;
            gap: 35px;
            align-items: center;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-navy);
            transition: var(--transition);
            font-weight: 400;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-pink);
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary-pink);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-btns {
            z-index: 10;
        }

        /* --- Animation ดินสอขยับ --- */
        .brand-icon {
            font-size: 3.5rem;
            display: inline-block;
            margin-bottom: 15px;
            animation: writing 2.5s infinite ease-in-out;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
        }

        @keyframes writing {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            25% {
                transform: translate(5px, -5px) rotate(15deg);
            }

            50% {
                transform: translate(-5px, 0px) rotate(-10deg);
            }

            75% {
                transform: translate(3px, -8px) rotate(10deg);
            }
        }

        /* --- Registration Box --- */
        .reg-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }

        .reg-box {
            width: 100%;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.5);
            text-align: center;
        }

        .title {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .subtitle {
            color: var(--light-gray);
            margin-bottom: 35px;
        }

        /* --- Form Elements --- */
        .name-row {
            display: flex;
            gap: 15px;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
            width: 100%;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: var(--transition);
            pointer-events: none;
        }

        .reg-input {
            width: 100%;
            padding: 16px 20px 16px 58px;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            font-family: 'Kanit';
            font-size: 1rem;
            outline: none;
            transition: var(--transition);
            box-sizing: border-box;
        }

        .reg-input:focus {
            border-color: var(--primary-pink);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 77, 141, 0.1);
        }

        .reg-input:focus+i {
            color: var(--primary-pink);
        }

        .btn-reg-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--dark-navy) 0%, #1e293b 100%);
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-reg-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .divider {
            margin: 25px 0;
            display: flex;
            align-items: center;
            color: #cbd5e1;
            font-size: 0.85rem;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .divider span {
            padding: 0 15px;
        }

        .btn-google-reg {
            width: 100%;
            padding: 14px;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            font-family: 'Kanit';
            transition: var(--transition);
        }

        .login-footer {
            margin-top: 30px;
            color: var(--light-gray);
        }

        .login-footer a {
            color: var(--primary-pink);
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 550px) {
            .name-row {
                flex-direction: column;
                gap: 0;
            }

            .reg-box {
                padding: 40px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    <nav>
        <a href="index.php" class="logo">✏️ Jod-Jum</a>

        <div class="nav-links">
            <a href="index.php">หน้าแรก</a>
            <a href="authors.php">นักเขียน</a>
        </div>

        <div class="nav-btns">
            <a href="#" style="color: var(--dark-navy); font-size: 1.2rem;"><i class="fas fa-shopping-cart"></i></a>
        </div>
    </nav>

    <div class="reg-container">
        <div class="reg-box">
            <div class="brand-icon">✏️</div>

            <h1 class="title">สร้างบัญชีใหม่</h1>
            <p class="subtitle">เริ่มต้นบันทึกโน้ตที่สวยงามกับเราได้ฟรี</p>

            <form action="register_db.php" method="POST">
                <div class="name-row">
                    <div class="input-group">
                        <input type="text" name="firstname" class="reg-input" placeholder="ชื่อ" required>
                        <i class="far fa-user"></i>
                    </div>
                    <div class="input-group">
                        <input type="text" name="lastname" class="reg-input" placeholder="นามสกุล" required>
                        <i class="far fa-user"></i>
                    </div>
                </div>

                <div class="input-group">
                    <input type="email" name="email" class="reg-input" placeholder="อีเมล" required>
                    <i class="far fa-envelope"></i>
                </div>

                <div class="input-group">
                    <input type="password" name="password" class="reg-input" placeholder="รหัสผ่าน" required>
                    <i class="fas fa-lock"></i>
                </div>

                <div class="input-group">
                    <input type="password" name="confirm_password" class="reg-input" placeholder="ยืนยันรหัสผ่าน"
                        required>
                    <i class="fas fa-shield-alt"></i>
                </div>

                <button type="submit" class="btn-reg-submit">สร้างบัญชีผู้ใช้</button>

                <div class="divider"><span>หรือสมัครด้วย</span></div>

              
            </form>

            <div class="login-footer">
                มีบัญชีอยู่แล้ว? <a href="login.html">เข้าสู่ระบบเลย</a>
            </div>
        </div>
    </div>

</body>

</html>