<?php
session_start();
require './db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Missing order ID.");
}

$order_id = intval($_GET['id']);
$buyer_id = $_SESSION['user']['id'];

// Get quantity and crop_id to restore stock
$stmt = $conn->prepare("SELECT crop_id, quantity FROM orders WHERE id = ? AND buyer_id = ? AND status = 'Pending'");
$stmt->bind_param("ii", $order_id, $buyer_id);
$stmt->execute();
$stmt->bind_result($crop_id, $quantity);
if ($stmt->fetch()) {
    $stmt->close();

    // Restore crop quantity
    $update = $conn->prepare("UPDATE crops SET quantity = quantity + ? WHERE id = ?");
    $update->bind_param("ii", $quantity, $crop_id);
    $update->execute();
    $update->close();

    // Delete order
    $del = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $del->bind_param("i", $order_id);
    $del->execute();
    $del->close();

    header("Location: view_order.php");
    exit();
} else {
    echo "Order not found or already processed.";
}
?>
