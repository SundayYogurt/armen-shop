<?php
require_once 'includes/db_connect.php';

$message = "";

// เมื่อกดปุ่ม submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $image = $_POST['image'];

    // ป้องกัน SQL Injection แบบพื้นฐาน
    $name = $conn->real_escape_string($name);
    $price = $conn->real_escape_string($price);
    $image = $conn->real_escape_string($image);

    $sql = "INSERT INTO product (product_name, product_price, image)
        VALUES ('$name', '$price', '$image')";

    if ($conn->query($sql) === TRUE) {
        $message = "เพิ่มสินค้าสำเร็จ!";
    } else {
        $message = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า - ร้านขายตุ๊กตา</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 50px 20px;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2d3436;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #00b894, #00cec9);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3436;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #dfe6e9;
            border-radius: 10px;
            font-family: "Poppins", Arial, sans-serif;
            font-size: 14px;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #00b894;
            box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0, 184, 148, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        button:hover {
            background: linear-gradient(135deg, #00cec9 0%, #00b894 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 184, 148, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .msg {
            text-align: center;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 10px;
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 184, 148, 0.3);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #00b894;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: #00cec9;
            transform: translateX(-5px);
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>➕ เพิ่มสินค้าใหม่</h2>

        <?php if ($message): ?>
            <div class="msg">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" name="product_name" placeholder="กรอกชื่อสินค้า" required>
            </div>

            <div class="form-group">
                <label>ราคา (บาท)</label>
                <input type="number" name="product_price" placeholder="0.00" step="0.01" required>
            </div>

            <div class="form-group">
                <label>URL รูปภาพ</label>
                <input type="text" name="image" placeholder="https://example.com/image.jpg หรือ images/xxx.jpg">
            </div>

            <button type="submit">เพิ่มสินค้า</button>
        </form>

        <a href="index.php" class="back-link">← กลับหน้าหลัก</a>
    </div>

</body>

</html>

<?php $conn->close(); ?>