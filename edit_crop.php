<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'farmer') {
    header("Location: ../index.php");
    exit();
}

$farmer_id = $_SESSION['user']['id'];
$id = intval($_GET['id'] ?? 0);
$message = '';

$result = $conn->query("SELECT * FROM crops WHERE id = $id AND farmer_id = $farmer_id");
if (!$result || $result->num_rows == 0) {
    echo "Crop not found.";
    exit();
}
$crop = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $image_path = $crop['image'];
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $image_path = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("UPDATE crops SET name=?, type=?, description=?, quantity=?, price=?, image=? WHERE id=? AND farmer_id=?");
    $stmt->bind_param("sssidsii", $name, $type, $description, $quantity, $price, $image_path, $id, $farmer_id);
    
    if ($stmt->execute()) {
        $message = "Crop updated successfully!";
        $crop = array_merge($crop, $_POST, ['image' => $image_path]);
    } else {
        $message = "Update failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Crop</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="assets/form.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <h2>Edit Crop</h2>
    <?php if ($message) echo "<p style='color:green;'>$message</p>"; ?>

    <form method="POST" enctype="multipart/form-data" class="crop-form">
        <label>Crop Name:</label>
        <input type="text" name="name" value="<?php echo $crop['name']; ?>" required>

        <label>Crop Type:</label>
        <input type="text" name="type" value="<?php echo $crop['type']; ?>">

        <label>Description:</label>
        <textarea name="description"><?php echo $crop['description']; ?></textarea>

        <label>Quantity:</label>
        <input type="number" name="quantity" value="<?php echo $crop['quantity']; ?>" required>

        <label>Price (TZS):</label>
        <input type="number" step="0.01" name="price" value="<?php echo $crop['price']; ?>" required>

        <label>Change Image:</label>
        <input type="file" name="image" id="image">
        <img id="preview" src="<?php echo $crop['image']; ?>" style="max-width:100%; margin-top:10px;"><br><br>

        <button type="submit">Update Crop</button>
    </form>
</div>

<script>
document.getElementById("image").onchange = function (e) {
    const reader = new FileReader();
    reader.onload = function (e) {
        const preview = document.getElementById("preview");
        preview.src = e.target.result;
        preview.style.display = "block";
    };
    reader.readAsDataURL(e.target.files[0]);
};
</script>
</body>
</html>
