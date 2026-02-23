<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'buyer') {
    header("Location: ../index.php");
    exit();
}
require 'db.php';

$buyer_id = $_SESSION['user']['id'];

// Fetch recent orders for this buyer
$orders = [];
$sql_orders = "
    SELECT o.id, c.name AS crop_name, o.quantity, o.status
    FROM orders o
    JOIN crops c ON o.crop_id = c.id
    WHERE o.buyer_id = ?
    ORDER BY o.created_at DESC
    LIMIT 5
";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("i", $buyer_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
while ($row = $result_orders->fetch_assoc()) {
    $orders[] = $row;
}

// Fetch recommended crops (all available crops with quantity > 0)
$crops = [];
$sql_crops = "SELECT * FROM crops WHERE quantity > 0 ORDER BY created_at DESC LIMIT 6";
$result_crops = $conn->query($sql_crops);
while ($row = $result_crops->fetch_assoc()) {
    $crops[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buyer Dashboard</title>
    <link rel="stylesheet" href="./assets/sidebar.css">
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
         
            color: #22223b;
            min-height: 100vh;
             background: 
          url('background.jpeg') no-repeat center center fixed;
          background-size: cover;
   
   

        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.10);
            padding: 36px 32px 28px 32px;
        }
        h1 {
            color: #256029;
            margin-bottom: 10px;
            font-weight: 700;
        }
        h2 {
            color: #3a5a40;
            margin-bottom: 18px;
            font-weight: 700;
        }
        .dashboard-links {
            margin: 24px 0 36px 0;
            display: flex;
            gap: 18px;
        }
        .dashboard-links a {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(90deg, #38b6ff 0%, #4f8cff 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.05em;
            box-shadow: 0 2px 8px rgba(56, 182, 255, 0.08);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .dashboard-links a:hover {
            background: linear-gradient(90deg, #4f8cff 0%, #38b6ff 100%);
            box-shadow: 0 4px 16px rgba(56, 182, 255, 0.16);
        }
        .dashboard-row {
            display: flex;
            gap: 24px;
            margin-bottom: 28px;
        }
        .card {
            background: #f1f5f9;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 22px 18px 16px 18px;
            flex: 1;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #f9fafb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
        }
        .orders-table th, .orders-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e0e7ff;
            text-align: left;
        }
        .orders-table th {
            background: #e0e7ff;
            color: #2563eb;
            font-weight: 600;
        }
        .orders-table tr:last-child td {
            border-bottom: none;
        }
        .orders-table tr:hover {
            background: #e0f2fe;
        }
        .status-badge {
            padding: 5px 16px;
            border-radius: 12px;
            font-size: 0.97em;
            font-weight: 500;
            display: inline-block;
        }
        .status-badge.Pending { background: #fef9c3; color: #b45309; }
        .status-badge.Completed { background: #bbf7d0; color: #166534; }
        .status-badge.Cancelled { background: #fecaca; color: #991b1b; }
        .crop-list {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }
        .crop-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 14px 10px 10px 10px;
            width: 200px;
            text-align: center;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .crop-card:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 8px 24px rgba(56, 182, 255, 0.13);
        }
        .crop-card img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 8px;
            background: #e0e7ff;
        }
        .crop-card h4 {
            margin: 6px 0 2px 0;
            color: #256029;
            font-size: 1.05em;
        }
        .crop-card p {
            margin: 0 0 4px 0;
            font-size: 0.97em;
        }
        .crop-card .price {
            color: #2563eb;
            font-weight: bold;
            font-size: 1.01em;
        }
        @media (max-width: 900px) {
            .container { padding: 12px; }
            .dashboard-row { flex-direction: column; gap: 12px; }
            .crop-list { flex-direction: column; gap: 10px; }
            .crop-card { width: 100%; }
        }
    </style>
</head>
<body>
<?php include './sidebar.php'; ?>
<div class="content container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h1>
    <p>Manage your orders and browse available crops.</p>

    <div class="dashboard-links">
        <a href="./browse_crops.php">Browse Crops</a>
        <a href="./place_order.php">My Orders</a>
    </div>

    <div class="dashboard-row">
        <!-- Recent Orders -->
        <div class="card">
            <h2>Recent Orders</h2>
            <table class="orders-table">
                <tr>
                    <th>Order ID</th>
                    <th>Crop</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['crop_name']); ?></td>
                            <td><?php echo $order['quantity']; ?></td>
                            <td>
                                <span class="status-badge <?php echo ucfirst($order['status']); ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="color:#888;">No recent orders.</td></tr>
                <?php endif; ?>
            </table>
        </div>
        <!-- Recommended Crops -->
        <div class="card">
            <h2>Recommended Crops</h2>
            <div class="crop-list">
                <?php if (count($crops) > 0): ?>
                    <?php foreach ($crops as $crop): ?>
                        <div class="crop-card">
                            <img src="<?php echo !empty($crop['image']) ? htmlspecialchars($crop['image']) : './assets/no-image.png'; ?>" alt="<?php echo htmlspecialchars($crop['name']); ?>">
                            <h4><?php echo htmlspecialchars($crop['name']); ?></h4>
                            <p>Type: <?php echo htmlspecialchars($crop['type']); ?></p>
                            <p class="price">TZS <?php echo number_format($crop['price'], 2); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:#888;">No crops available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
// filepath: c:\wamp64\www\crop_market\buyer_dashboard.php