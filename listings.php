<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ./index.php");
    exit();
}
require 'db.php';

$farmer_id = $_SESSION['user']['id'];

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM crops WHERE id = $id AND farmer_id = $farmer_id");
    header("Location: listings.php");
    exit();
}

// Handle update
if (isset($_POST['update_crop'])) {
    $edit_id = intval($_POST['edit_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = 'uploads/' . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $conn->query("UPDATE crops SET name='$name', type='$type', quantity=$quantity, price=$price, description='$description', image='$targetPath' WHERE id=$edit_id AND farmer_id=$farmer_id");
        }
    } else {
        $conn->query("UPDATE crops SET name='$name', type='$type', quantity=$quantity, price=$price, description='$description' WHERE id=$edit_id AND farmer_id=$farmer_id");
    }

    header("Location: listings.php");
    exit();
}

$result = $conn->query("SELECT * FROM crops WHERE farmer_id = $farmer_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Listings</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <style>
         body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
         
            color: #22223b;
            min-height: 100vh;
             background: 
          url('background.jpeg') no-repeat center center fixed;
          background-size: cover;
   
         }
        .listing-container {
            max-width: 1100px;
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
        }
        .crop-card {
            display: flex;
            gap: 24px;
            margin-bottom: 28px;
            background: #f1f5f9;
            padding: 18px 18px 14px 18px;
            border-radius: 14px;
            align-items: center;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            transition: box-shadow 0.18s, transform 0.18s;
        }
        .crop-card:hover {
            box-shadow: 0 8px 24px rgba(56, 182, 255, 0.13);
            transform: translateY(-4px) scale(1.01);
        }
        .crop-card img {
            max-width: 140px;
            max-height: 110px;
            border-radius: 10px;
            object-fit: cover;
            background: #e0e7ff;
            border: 2px solid #e0e7ff;
        }
        .crop-details {
            flex: 1;
        }
        .crop-details h3 {
            margin: 0 0 8px 0;
            color: #256029;
            font-size: 1.18em;
        }
        .crop-details p {
            margin: 2px 0;
            font-size: 1em;
        }
        .crop-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .crop-actions a, .crop-actions button {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.18s, box-shadow 0.18s;
            box-shadow: 0 2px 8px rgba(56, 182, 255, 0.08);
        }
        .edit-btn { background: linear-gradient(90deg, #38b6ff 0%, #4f8cff 100%); }
        .edit-btn:hover { background: linear-gradient(90deg, #4f8cff 0%, #38b6ff 100%); }
        .delete-btn { background: linear-gradient(90deg, #e74c3c 0%, #ff7675 100%); }
        .delete-btn:hover { background: linear-gradient(90deg, #ff7675 0%, #e74c3c 100%); }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 99;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.4);
            transition: background 0.2s;
        }
        .modal-content {
            background: #fff;
            margin: 7% auto;
            padding: 28px 24px 18px 24px;
            width: 95%;
            max-width: 420px;
            border-radius: 14px;
            position: relative;
            box-shadow: 0 8px 32px rgba(30, 41, 59, 0.18);
            animation: modalFadeIn 0.25s;
        }
        @keyframes modalFadeIn {
            from { transform: translateY(-40px) scale(0.97); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }
        .close {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 22px;
            font-weight: bold;
            color: #2563eb;
            cursor: pointer;
        }
        .modal form input, .modal form textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid #bcd0ee;
            border-radius: 8px;
            font-size: 1em;
            background: #f7fafc;
            transition: border 0.2s;
        }
        .modal form input:focus, .modal form textarea:focus {
            border-color: #38b6ff;
            outline: none;
        }
        .modal form button {
            background: linear-gradient(90deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 10px 0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.05em;
            font-weight: 600;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .modal form button:hover {
            background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);
            box-shadow: 0 4px 16px rgba(46, 204, 113, 0.16);
        }
        label {
            font-weight: 600;
            color: #256029;
            margin-bottom: 4px;
        }
        @media (max-width: 700px) {
            .listing-container { padding: 10px 2px; }
            .crop-card { flex-direction: column; align-items: flex-start; gap: 10px; }
            .crop-card img { width: 100%; max-width: 100%; }
            .crop-actions { flex-direction: row; gap: 10px; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content listing-container">
    <h2>My Crop Listings</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="crop-card">
            <img src="<?php echo $row['image'] ?: 'assets/default.jpg'; ?>" alt="Crop Image">
            <div class="crop-details">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($row['type']); ?></p>
                <p><strong>Quantity:</strong> <?php echo $row['quantity']; ?> Kg</p>
                <p><strong>Price:</strong> TZS <?php echo number_format($row['price'], 2); ?></p>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
            </div>
            <div class="crop-actions">
                <button class="edit-btn" onclick="openModal('modal<?php echo $row['id']; ?>')">Edit</button>
                <a class="delete-btn" href="my_listings.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this crop?')">Delete</a>
            </div>
        </div>

        <!-- Modal -->
        <div id="modal<?php echo $row['id']; ?>" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('modal<?php echo $row['id']; ?>')">&times;</span>
                <h3>Edit Crop: <?php echo htmlspecialchars($row['name']); ?></h3>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                    <label>Crop Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    <label>Crop Type</label>
                    <input type="text" name="type" value="<?php echo htmlspecialchars($row['type']); ?>" required>
                    <label>Quantity (Kg)</label>
                    <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required>
                    <label>Price (TZS)</label>
                    <input type="number" name="price" value="<?php echo $row['price']; ?>" required>
                    <label>Description</label>
                    <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                    <label>Change Image (optional):</label>
                    <input type="file" name="image">
                    <button type="submit" name="update_crop">Save Changes</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = "block";
    }
    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }

    // Close modals if user clicks outside them
    window.onclick = function(event) {
        document.querySelectorAll('.modal').forEach(modal => {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        });
    }
</script>
</body>
</html>
