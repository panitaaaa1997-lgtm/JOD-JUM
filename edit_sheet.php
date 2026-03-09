<?php
session_start();
require_once 'config.php';

// 1. ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = (int) $_SESSION['user_id'];

// 2. ตรวจสอบ ID สินค้า
if (!isset($_GET['id'])) {
    header("Location: writer_dashboard.php");
    exit();
}

$product_id = (int) $_GET['id'];

// 3. ดึงข้อมูลเดิม (เช็คสิทธิ์เจ้าของผลงาน)
$stmt = $conn->prepare("SELECT * FROM seller WHERE product_id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $product_id, $uid);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<script>alert('ไม่พบข้อมูลหรือคุณไม่มีสิทธิ์แก้ไข'); window.location.href='writer_dashboard.php';</script>";
    exit();
}

// 4. ส่วนของการอัปเดตข้อมูล
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_sheet'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = (float) $_POST['price'];
    $category = $_POST['category'];

    if (!empty($_FILES['cover_image']['name'])) {
        $image_name = time() . '_' . $_FILES['cover_image']['name'];
        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], "uploads/covers/" . $image_name)) {
            $stmt_up = $conn->prepare("UPDATE seller SET title=?, description=?, price=?, category=?, cover_image=? WHERE product_id=? AND user_id=?");
            $stmt_up->bind_param("ssdssii", $title, $description, $price, $category, $image_name, $product_id, $uid);
        }
    } else {
        $stmt_up = $conn->prepare("UPDATE seller SET title=?, description=?, price=?, category=? WHERE product_id=? AND user_id=?");
        $stmt_up->bind_param("ssdsii", $title, $description, $price, $category, $product_id, $uid);
    }

    if ($stmt_up->execute()) {
        echo "<script>alert('อัปเดตผลงานสำเร็จ! ✨'); window.location.href='writer_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขผลงาน - Jod-Jum</title>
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

        /* --- Sidebar Style --- */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1c2533 0%, #2c3a4e 100%);
            min-height: 100vh;
            color: white;
            padding: 40px 20px;
            position: fixed;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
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

        .form-card {
            background: white;
            padding: 45px;
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            max-width: 900px;
            margin: 0 auto;
        }

        .header-title {
            margin-bottom: 35px;
            border-left: 6px solid var(--primary-pink);
            padding-left: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #64748b;
            font-size: 0.9rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #f1f5f9;
            border-radius: 18px;
            font-family: 'Kanit', sans-serif;
            background: #f8fafc;
            transition: var(--transition);
            box-sizing: border-box;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-pink);
            background: white;
            box-shadow: 0 0 0 4px rgba(255, 77, 141, 0.1);
        }

        /* --- Image Preview Area --- */
        .image-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            background: #fff5f8;
            padding: 25px;
            border-radius: 25px;
            margin-bottom: 30px;
        }

        .current-img-box {
            width: 120px;
            height: 160px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border: 3px solid white;
        }

        .current-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- Buttons --- */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-update {
            flex: 2;
            background: linear-gradient(45deg, var(--primary-pink), var(--primary-light));
            color: white;
            padding: 18px;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 10px 20px rgba(255, 77, 141, 0.2);
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 77, 141, 0.4);
        }

        .btn-cancel {
            flex: 1;
            background: #f1f5f9;
            color: #64748b;
            text-align: center;
            text-decoration: none;
            padding: 18px;
            border-radius: 20px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>JOD-JUM</h2>
        <a href="writer_dashboard.php" class="menu-item active">
            <i class="fas fa-th-large"></i> แดชบอร์ด
        </a>
        <a href="upload_sheet.php" class="menu-item">
            <i class="fas fa-file-upload"></i> ลงขายชีทสรุป
        </a>
        <a href="sales_history.php" class="menu-item">
            <i class="fas fa-history"></i> ประวัติยอดขาย
        </a>
        <div style="margin-top: 100px;">
            <a href="index.php" class="menu-item"><i class="fas fa-store"></i> หน้าหลัก</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-title">
            <h1 style="margin:0;">แก้ไขรายละเอียดผลงาน 📝</h1>
            <p style="color: #64748b;">อัปเดตข้อมูลชีทสรุปของคุณให้ดึงดูดลูกค้ามากขึ้น</p>
        </div>

        <div class="form-card">
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="image-section">
                    <div class="current-img-box">
                        <?php
                        $img = !empty($product['cover_image']) ? "uploads/covers/" . $product['cover_image'] : "https://via.placeholder.com/120x160";
                        ?>
                        <img src="<?= $img ?>"
                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png'">
                    </div>
                    <div style="flex:1;">
                        <label>เปลี่ยนรูปหน้าปกใหม่</label>
                        <input type="file" name="cover_image" accept="image/*">
                        <p style="font-size: 0.8rem; color: #ff85b3; margin-top: 10px;">* แนะนำขนาด 1200x1600 px
                            (แนวตั้ง) เพื่อความสวยงาม</p>
                    </div>
                    <div style="flex:1;">
                        <label>แก้ไขไฟล์</label>
                        <input type="file" name="file_path" accept=".pdf">
                        <p style="font-size: 0.8rem; color: #ff85b3; margin-top: 10px;">* เเนะนำขนาดไฟล์ไม่เกิน2MB</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group full">
                        <label><i class="fas fa-pen"></i> ชื่อชีทสรุป</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" required
                            placeholder="เช่น สรุปสูตรฟิสิกส์ ม.ปลาย">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> หมวดหมู่</label>
                        <select name="category">
                            <?php
                            $cats = ['จุฬาลงกรณ์มหาวิทยาลัย', 'มหาวิทยาลัยธรรมศาสตร์', 'มหาวิทยาลัยเชียงใหม่', 
                            'มหาวิทยาลัยกรุงเทพ', 'มหาวิทยาลัยมหิดล','มหาวิทยาลัยศรีนครินทรวิโรฒ','มหาวิทยาลัยศิลปากร',
                            'มหาวิทยาลัยขอนแก่น','มหาวิทยาลัยเทคโนโลยีพระจอมเกล้าพระนครเหนือ','มหาวิทยาลัยนเรศวร',
                            'มหาวิทยาลัยสงขลานครินทร์','มหาวิทยาลัยมหาสารคาม'];
                            foreach ($cats as $c):
                                ?>
                                <option value="<?= $c ?>" <?= ($product['category'] == $c) ? 'selected' : '' ?>><?= $c ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-baht-sign"></i> ราคาขาย (บาท)</label>
                        <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="form-group full">
                        <label><i class="fas fa-align-left"></i> รายละเอียดสินค้า</label>
                        <textarea name="description" rows="5"
                            placeholder="เขียนคำอธิบายสั้นๆ เกี่ยวกับเนื้อหาข้างใน..."><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="writer_dashboard.php" class="btn-cancel">ยกเลิก</a>
                    <button type="submit" name="update_sheet" class="btn-update">
                        <i class="fas fa-check-circle"></i> ยืนยันการแก้ไขข้อมูล
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>

</html>