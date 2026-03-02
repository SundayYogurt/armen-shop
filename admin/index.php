<?php
require_once '../includes/db_connect.php';

// ดึงสถิติ
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_categories = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_sales = $conn->query("SELECT SUM(total_price) as total FROM orders")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ร้านขายตุ๊กตา</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }

        .dashboard-card {
            background: white;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #00b894, #00cec9);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .dashboard-card:hover::before {
            opacity: 1;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 184, 148, 0.2);
            border-color: #00b894;
        }

        .dashboard-card h3 {
            background: linear-gradient(135deg, #00b894, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: 700;
        }

        .dashboard-card .number {
            font-size: 40px;
            font-weight: 700;
            color: #2d3436;
            margin: 10px 0;
        }

        .dashboard-card .label {
            color: #636e72;
            margin-top: 8px;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <h1>⚙️ Admin Dashboard</h1>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="admin-nav">
                <a href="products.php">จัดการสินค้า</a>
                <a href="categories.php">จัดการหมวดหมู่</a>
                <a href="orders.php">จัดการคำสั่งซื้อ</a>
                <a href="../">ไปที่หน้าแรก</a>
            </div>

            <h2>สถิติร้านขายตุ๊กตา</h2>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>📦 สินค้า</h3>
                    <div class="number"><?php echo $total_products; ?></div>
                    <div class="label">ทั้งหมด</div>
                </div>

                <div class="dashboard-card">
                    <h3>📂 หมวดหมู่</h3>
                    <div class="number"><?php echo $total_categories; ?></div>
                    <div class="label">ทั้งหมด</div>
                </div>

                <div class="dashboard-card">
                    <h3>📋 คำสั่งซื้อ</h3>
                    <div class="number"><?php echo $total_orders; ?></div>
                    <div class="label">ทั้งหมด</div>
                </div>

                <div class="dashboard-card">
                    <h3>💰 ยอดขายรวม</h3>
                    <div class="number">฿<?php echo number_format($total_sales, 0); ?></div>
                    <div class="label">ทั้งหมด</div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 ร้านขายตุ๊กตา | Admin Panel 💼</p>
    </footer>
</body>

</html>
<?php $conn->close(); ?>