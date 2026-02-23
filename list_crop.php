<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'farmer') {
    header("Location: ../index.php");
    exit();
}

require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $farmer_id = $_SESSION['user']['id'];

    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_path = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("INSERT INTO crops (farmer_id, name, type, description, quantity, price, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssids", $farmer_id, $name, $type, $description, $quantity, $price, $image_path);

    if ($stmt->execute()) {
        header("Location: listings.php"); // 🚀 Redirect to listings page
        exit();
    } else {
        $message = "Error listing crop.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>List New Crop</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <style>
        .content {
            margin-left: 70px;
            padding: 20px;
            transition: margin-left 0.3s;
        }

        .sidebar:hover ~ .content {
            margin-left: 230px;
        }

        form.crop-form {
            max-width: 600px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .crop-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .crop-form input[type="text"],
        .crop-form input[type="number"],
        .crop-form input[type="file"],
        .crop-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .crop-form button {
            background-color: #2b9348;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .crop-form button:hover {
            background-color: #23813d;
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
        <h2>List a New Crop</h2>
        <?php if (!empty($message)) echo "<p style='color: green;'>$message</p>"; ?>
        <form method="POST" enctype="multipart/form-data" class="crop-form">
            <label for="name">Crop Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="type">Crop Type:</label>
            <input type="text" name="type" id="type">

            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="3"></textarea>

            <label for="quantity">Quantity (Kg):</label>
            <input type="number" name="quantity" id="quantity" required>

            <label for="price">Price (TZS):</label>
            <input type="number" step="0.01" name="price" id="price" required>

            <label for="image">Upload Image:</label>
            <input type="file" name="image" id="image">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
