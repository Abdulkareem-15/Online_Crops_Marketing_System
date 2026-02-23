<?php
session_start();
ini_set('display_errors', 1); // Enable error messages for debugging
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

require './db.php';

// Validate input
if (!isset($_GET['crop_id'], $_GET['price'], $_GET['quantity'])) {
    die("Missing crop_id, price, or quantity");
}

$crop_id = intval($_GET['crop_id']);
$quantity = intval($_GET['quantity']);
$price = floatval($_GET['price']);
$total_price = $price * $quantity;
$buyer_id = $_SESSION['user']['id'];

// Optional: check if crop exists and has enough quantity
$stmt = $conn->prepare("SELECT quantity FROM crops WHERE id = ?");
$stmt->bind_param("i", $crop_id);
$stmt->execute();
$stmt->bind_result($available_qty);
$stmt->fetch();
$stmt->close();

if ($quantity > $available_qty) {
    die("Not enough quantity available.");
}

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (crop_id, buyer_id, quantity, total_price, status) VALUES (?, ?, ?, ?, 'Pending')");
$stmt->bind_param("iiid", $crop_id, $buyer_id, $quantity, $total_price);

if ($stmt->execute()) {
    // Reduce crop quantity
    $update = $conn->prepare("UPDATE crops SET quantity = quantity - ? WHERE id = ?");
    $update->bind_param("ii", $quantity, $crop_id);
    $update->execute();
    $update->close();

    header("Location: view_order.php"); // Redirect to view orders page
    exit();
} else {
    echo "Order failed: " . $stmt->error;
}

$stmt->close();
?>
