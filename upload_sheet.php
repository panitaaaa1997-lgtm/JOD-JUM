<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงขายชีทสรุป - JOD-JUM</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #ff4d8d;
            --gradient-pink: linear-gradient(135deg, #ff4d8d 0%, #ff85b3 100%);
            --bg-body: #f0f2f5;
            --text-dark: #2d3436;
            --text-gray: #636e72;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background: var(--bg-body);
            margin: 0;
            padding: 40px 20px;
            color: var(--text-dark);
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: var(--gradient-pink);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }

        h2 {
            font-size: 2rem;
            color: var(--primary-pink);
            margin: 0;
            font-weight: 600;
        }

        p.subtitle {
            color: var(--text-gray);
            margin-top: 10px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--text-dark);
        }

        label i {
            color: var(--primary-pink);
            width: 20px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #edf2f7;
            border-radius: 15px;
            font-family: 'Kanit', sans-serif;
            font-size: 1rem;
            box-sizing: border-box;
            background: #fcfdfe;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #ffb8d1;
            background: white;
            box-shadow: 0 0 0 4px rgba(255, 77, 141, 0.1);
        }

        input[type="file"] {
            width: 100%;
            padding: 10px;
            background: #f8fafc;
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--gradient-pink);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(255, 77, 141, 0.3);
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            filter: brightness(1.05);
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header-section">
            <h2><i class="fas fa-cloud-upload-alt"></i> ลงขายผลงาน</h2>
            <p class="subtitle">แบ่งปันความรู้ของคุณและสร้างรายได้ไปกับ JOD-JUM</p>
        </div>

        <form action="upload_db.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-pen-fancy"></i> ชื่อชีทสรุป</label>
                <input type="text" name="title" placeholder="เช่น สรุปฟิสิกส์ ม.ปลาย" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label><i class="fas fa-university"></i> วิชา</label>
                    <select name="category" required>
                        <option value="จุฬาลงกรณ์มหาวิทยาลัย">จุฬาลงกรณ์มหาวิทยาลัย</option>
                        <option value="มหาวิทยาลัยธรรมศาสตร์">มหาวิทยาลัยธรรมศาสตร์</option>
                        <option value="มหาวิทยาลัยเชียงใหม่">มหาวิทยาลัยเชียงใหม่ </option>
                        <option value="มหาวิทยาลัยกรุงเทพ">มหาวิทยาลัยกรุงเทพ</option>
                        <option value="มหาวิทยาลัยมหิดล">มหาวิทยาลัยมหิดล</option>
                        <option value="มหาวิทยาลัยศรีนครินทรวิโรฒ">มหาวิทยาลัยศรีนครินทรวิโรฒ</option>
                        <option value="มหาวิทยาลัยศิลปากร">มหาวิทยาลัยศิลปากร </option>
                        <option value="มหาวิทยาลัยขอนแก่น">มหาวิทยาลัยขอนแก่น</option>
                        <option value="มหาวิทยาลัยเทคโนโลยีพระจอมเกล้าพระนครเหนือ">มหาวิทยาลัยเทคโนโลยีพระจอมเกล้าพระนครเหนือ</option>
                        <option value="มหาวิทยาลัยนเรศวร">มหาวิทยาลัยนเรศวร</option>
                        <option value="มหาวิทยาลัยสงขลานครินทร์">มหาวิทยาลัยสงขลานครินทร์</option>
                        <option value="มหาวิทยาลัยมหาสารคาม">มหาวิทยาลัยมหาสารคาม</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> ราคา (บาท)</label>
                    <input type="number" name="price" placeholder="0.00" step="0.01" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-align-left"></i> รายละเอียดเพิ่มเติม</label>
                <textarea name="description" rows="4" placeholder="บอกจุดเด่นของชีทคุณ..."></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-image"></i> รูปหน้าปกชีท (JPG/PNG)</label>
                <input type="file" name="cover_image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-file-pdf"></i> ไฟล์ชีทสรุป (PDF เท่านั้น)</label>
                <input type="file" name="file_path" accept=".pdf" required>
            </div>

            <button type="submit" name="submit_upload" class="btn-submit">
                <i class="fas fa-rocket"></i> อัปโหลดผลงานเลย!
            </button>

            <a href="writer_dashboard.php" class="btn-cancel">
                <i class="fas fa-times"></i> ยกเลิกและกลับหน้าแดชบอร์ด
            </a>
        </form>
    </div>
</body>

</html>