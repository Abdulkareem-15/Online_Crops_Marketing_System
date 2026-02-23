<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ../index.php");
    exit();
}

require './db.php';

$farmer_id = $_SESSION['user']['id'];

// Fetch all orders made for crops by this farmer
$stmt = $conn->prepare("
    SELECT o.id, o.quantity, o.total_price, o.status, c.name AS crop_name, u.name AS buyer_name
    FROM orders o
    JOIN crops c ON o.crop_id = c.id
    JOIN users u ON o.buyer_id = u.id
    WHERE c.farmer_id = ?
    ORDER BY o.id DESC
");
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crop Orders Received</title>
    <link rel="stylesheet" href="./assets/sidebar.css">
    <style>
        body{
  min-height: 100vh;
             background: 
          url('background.jpeg') no-repeat center center fixed;
          background-size: cover;
        }
         .content {
            max-width: 950px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.10);
            padding: 36px 32px 28px 32px;
        }
        h2 {
            color: #3a5a40;
            margin-bottom: 28px;
            font-weight: 700;
            text-align: left;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #f9fafb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
        }
        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #e0e7ff;
            text-align: center;
            font-size: 1.02em;
        }
        th {
            background: #e0e7ff;
            color: #2563eb;
            font-weight: 600;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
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
        @media (max-width: 700px) {
            .content { padding: 12px 2px; }
            table, thead, tbody, th, td, tr { display: block; }
            th, td { padding: 10px 8px; }
            tr { margin-bottom: 18px; }
            th { text-align: left; }
        }
    </style>
</head>
<body>
    <?php include './sidebar.php'; ?>
    <div class="content">
        <h2>Orders for Your Crops</h2>
        <table>
            <thead>
                <tr>
                    <th>Crop</th>
                    <th>Buyer</th>
                    <th>Quantity (Kg)</th>
                    <th>Total Price (TZS)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['crop_name']) ?></td>
                        <td><?= htmlspecialchars($order['buyer_name']) ?></td>
                        <td><?= $order['quantity'] ?></td>
                        <td><?= number_format($order['total_price'], 2) ?></td>
                        <td>
                            <span class="status-badge <?= ucfirst($order['status']) ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="color:#888;">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
