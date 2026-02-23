<?php
session_start();
require './db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = intval($_POST['quantity']);
    $stmt = $conn->prepare("UPDATE orders SET quantity = ? WHERE id = ? AND buyer_id = ?");
    $stmt->bind_param("iii", $quantity, $id, $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->close();
    header("Location: my_orders.php");
    exit();
}

$stmt = $conn->prepare("SELECT quantity FROM orders WHERE id = ? AND buyer_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user']['id']);
$stmt->execute();
$stmt->bind_result($current_qty);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head><title>Edit Order</title></head>
<body>
<h2>Edit Order</h2>
<form method="POST">
    <label>New Quantity:</label>
    <input type="number" name="quantity" value="<?= $current_qty ?>" min="1" required>
    <button type="submit">Update</button>
</form>
</body>
</html>
