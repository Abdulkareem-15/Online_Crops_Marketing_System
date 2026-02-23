<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

require '../db.php';
$result = $conn->query("SELECT c.*, u.name as farmer_name FROM crops c JOIN users u ON c.farmer_id = u.id ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Browse Crops</title>
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        .crop-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .crop-table th, .crop-table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        .crop-img { width: 80px; height: auto; }
    </style>
</head>
<body>
<?php include '../sidebar.php'; ?>
<div class="content">
    <h2>Available Crops</h2>
    <table class="crop-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Crop</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Farmer</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="<?php echo $row['image']; ?>" class="crop-img">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo number_format($row['price']); ?> TZS</td>
                    <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
