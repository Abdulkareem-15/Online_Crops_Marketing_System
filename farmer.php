<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'farmer') {
    header("Location: ./index.php");
    exit();
}
require 'db.php';

$farmer_id = $_SESSION['user']['id'];

// Fetch crops for this farmer
$crops = [];
$sql = "SELECT * FROM crops WHERE farmer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $crops[] = $row;
}

// Fetch recent orders for this farmer's crops
$orders = [];
$sql_orders = "
    SELECT o.*, c.name AS crop_name 
    FROM orders o
    JOIN crops c ON o.crop_id = c.id
    WHERE c.farmer_id = ?
    ORDER BY o.created_at DESC
    LIMIT 10
";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("i", $farmer_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
while ($row = $result_orders->fetch_assoc()) {
    $orders[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Farmer Dashboard</title>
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

        .crop-list { display: flex; flex-wrap: wrap; gap: 20px; }
        .crop-card {
            background: #f1f5f9;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 16px;
            width: 220px;
            text-align: center;
        }
        .crop-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            background: #e0e7ff;
        }
        .crop-card h4 { margin: 8px 0 4px 0; }
        .crop-card p { margin: 0 0 6px 0; font-size: 0.95em; }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .orders-table th, .orders-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #dbeafe;
            text-align: left;
        }
        .orders-table th {
            background: #e0e7ff;
        }
        .orders-table tr:hover {
            background: #f1f5f9;
        }
    </style>
</head>
<body>
    <?php include './sidebar.php'; ?>

    <div class="content container">
        <h2>Your Crops</h2>
        <div class="crop-list">
            <?php if (count($crops) > 0): ?>
                <?php foreach ($crops as $crop): ?>
                    <div class="crop-card">
                        <?php if (!empty($crop['image']) && file_exists($crop['image'])): ?>
                            <img src="<?php echo htmlspecialchars($crop['image']); ?>" alt="<?php echo htmlspecialchars($crop['name']); ?>">
                        <?php else: ?>
                            <img src="./assets/no-image.png" alt="No Image">
                        <?php endif; ?>
                        <h4><?php echo htmlspecialchars($crop['name']); ?></h4>
                        <p>Type: <?php echo htmlspecialchars($crop['type']); ?></p>
                        <p>Quantity: <?php echo htmlspecialchars($crop['quantity']); ?> kg</p>
                        <p>Price: TZS <?php echo number_format($crop['price'], 2); ?></p>
                        <p><small><?php echo htmlspecialchars($crop['description']); ?></small></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have not listed any crops yet.</p>
            <?php endif; ?>
        </div>

        <h2 style="margin-top:40px;">Recent Orders</h2>
        <table class="orders-table">
            <tr>
                <th>Order ID</th>
                <th>Crop</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['crop_name']); ?></td>
                        <td><?php echo $order['quantity']; ?></td>
                        <td>TZS <?php echo number_format($order['total_price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($order['status']); ?></td>
                        <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">No orders yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
// filepath: c:\wamp64\www\crop_market\farmer_dashboard.php