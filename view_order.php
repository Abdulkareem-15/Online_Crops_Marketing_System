<?php
session_start();
require './db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

$buyer_id = $_SESSION['user']['id'];
$result = $conn->prepare("
    SELECT o.*, c.name AS crop_name, c.type
    FROM orders o
    JOIN crops c ON o.crop_id = c.id
    WHERE o.buyer_id = ?
    ORDER BY o.created_at DESC
");
$result->bind_param("i", $buyer_id);
$result->execute();
$orders = $result->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        .content {
            margin-left: 70px;
            padding: 20px;
            transition: margin-left 0.3s;
        }

        .sidebar:hover ~ .content {
            margin-left: 230px;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .orders-table th, .orders-table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        .orders-table th {
            background-color: #f2f2f2;
        }

        .orders-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .action-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            background-color: blue;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
        }

        .cancel-btn {
            background-color:red;
        }

        .action-btn:hover {
            opacity: 0.9;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
        }

        .modal-content h3 {
            margin-top: 0;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .modal input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }

            .sidebar.open ~ .content {
                margin-left: 220px;
            }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
    <h2>My Orders</h2>

    <?php if (empty($orders)): ?>
        <p>No orders placed yet.</p>
    <?php else: ?>
        <table class="orders-table">
            <tr>
                <th>Crop</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['crop_name']) ?></td>
                <td><?= htmlspecialchars($order['type']) ?></td>
                <td><?= $order['quantity'] ?> Kg</td>
                <td><?= number_format($order['total_price']) ?> TZS</td>
                <td><?= htmlspecialchars($order['status']) ?></td>
                <td>
                    <?php if ($order['status'] === 'Pending'): ?>
                        <div class="action-group">
                            <a href="cancel_order.php?id=<?= $order['id'] ?>" class="action-btn cancel-btn"
                               onclick="return confirm('Cancel this order?')">Cancel</a>
                            <button class="action-btn" onclick="openEditModal(<?= $order['id'] ?>, <?= $order['quantity'] ?>)">Edit</button>
                        </div>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<!-- Edit Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <h3>Edit Order</h3>
        <form id="editForm" method="POST" action="update_order.php">
            <input type="hidden" name="order_id" id="modal_order_id">
            <label for="modal_quantity">Quantity (Kg)</label>
            <input type="number" name="quantity" id="modal_quantity" min="1" required>
            <div class="modal-footer">
                <button type="submit" class="action-btn">Update</button>
                <button type="button" class="action-btn cancel-btn" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(orderId, quantity) {
        document.getElementById('modal_order_id').value = orderId;
        document.getElementById('modal_quantity').value = quantity;
        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Close modal when clicking outside content
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
</script>
</body>
</html>
