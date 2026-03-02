<?php
require_once 'includes/db_connect.php';

// ดึงสินค้าทั้งหมด
$sql = "SELECT product_id, product_name, product_price, image FROM product LIMIT 12";
$result = $conn->query($sql);

$products = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ร้านขายตุ๊กตา - Doll Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        }

        .header {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            padding: 25px 0;
            box-shadow: 0 4px 20px rgba(0, 184, 148, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .header nav a:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .container {
            width: 1200px;
            max-width: 95%;
            margin: auto;
            padding: 20px 0;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #ff7675 0%, #fd79a8 100%);
            color: white;
            padding: 50px 30px;
            border-radius: 20px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 10px 30px rgba(255, 118, 117, 0.3);
        }

        .welcome-banner h2 {
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .welcome-banner p {
            font-size: 18px;
            opacity: 0.95;
        }

        h2 {
            text-align: left;
            margin: 40px 0 30px;
            font-size: 28px;
            color: #2d3436;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #00b894, #00cec9);
            border-radius: 2px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid transparent;
            position: relative;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #00b894, #00cec9, #74b9ff);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .product-card:hover::before {
            opacity: 1;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0, 184, 148, 0.25);
            border-color: #00b894;
        }

        .product-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: linear-gradient(135deg, #f5f6fa 0%, #dfe6e9 100%);
            transition: transform 0.4s;
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
        }

        .product-info {
            padding: 18px;
        }

        .product-info h3 {
            margin: 10px 0;
            font-size: 18px;
            color: #2d3436;
            font-weight: 600;
            line-height: 1.4;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .empty {
            text-align: center;
            color: #636e72;
            padding: 60px 20px;
            font-size: 18px;
            grid-column: 1 / -1;
        }

        .btn-add {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0, 184, 148, 0.3);
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #00cec9 0%, #00b894 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 184, 148, 0.4);
        }

        footer {
            background: linear-gradient(135deg, #2d3436 0%, #34495e 100%);
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 60px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="container">
            <h1>🧸 ร้านขายตุ๊กตา</h1>
            <nav>
                <a href="index.php">หน้าหลัก</a>
                <a href="products.php">สินค้า</a>
                <a href="cart.php">ตะกร้าสินค้า</a>
                <a href="admin/">จัดการร้าน</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            
            <div class="welcome-banner">
                <h2>🎉 ยินดีต้อนรับสู่ร้านขายตุ๊กตา</h2>
                <p>ตุ๊กตาคุณภาพดี ราคาถูก มีให้เลือกหลากหลาย</p>
            </div>

            <section class="products">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 30px;">
                    <h2 style="margin: 0; padding-bottom: 0;">สินค้าแนะนำ</h2>
                    <a href="add_product.php" class="btn-add">+ เพิ่มสินค้า</a>
                </div>

                <div class="product-grid">

                    <?php if (count($products) > 0): ?>

                        <?php foreach ($products as $product): ?>
                            <div class="product-card">

                                <?php if (!empty($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                        alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="product-image">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x240?text=No+Image" class="product-image">
                                <?php endif; ?>

                                <div class="product-info">
                                    <h3>
                                        <?php echo htmlspecialchars($product['product_name']); ?>
                                    </h3>

                                    <p class="price">
                                        ฿<?php echo number_format($product['product_price'], 2); ?>
                                    </p>
                                </div>

                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <p class="empty">ยังไม่มีสินค้าในร้าน</p>
                    <?php endif; ?>

                </div>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 ร้านขายตุ๊กตา | Powered by Love & Passion 💖</p>
    </footer>

</body>

</html>

<?php $conn->close(); ?>