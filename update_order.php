<?php
session_start();
require './db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $quantity = intval($_POST['quantity']);

    $stmt = $conn->prepare("SELECT c.price FROM orders o JOIN crops c ON o.crop_id = c.id WHERE o.id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->bind_result($price);
    $stmt->fetch();
    $stmt->close();

    $total_price = $quantity * $price;

    $update = $conn->prepare("UPDATE orders SET quantity = ?, total_price = ? WHERE id = ? AND status = 'Pending'");
    $update->bind_param("iii", $quantity, $total_price, $order_id);
    $update->execute();

    $_SESSION['success'] = "Order updated successfully.";
}

header("Location: view_order.php");
exit();
