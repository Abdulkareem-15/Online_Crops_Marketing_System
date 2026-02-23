<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch stats
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_farmers = $conn->query("SELECT COUNT(*) FROM users WHERE role='farmer'")->fetch_row()[0];
$total_buyers = $conn->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetch_row()[0];
$total_crops = $conn->query("SELECT COUNT(*) FROM crops")->fetch_row()[0];
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];

// Fetch recent users
$recent_users = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC LIMIT 5");

// Fetch recent crops
$recent_crops = $conn->query("SELECT c.id, c.name, c.type, u.name as farmer FROM crops c JOIN users u ON c.farmer_id=u.id ORDER BY c.created_at DESC LIMIT 5");

// Fetch recent orders
$recent_orders = $conn->query("SELECT o.id, c.name as crop, u.name as buyer, o.total_price, o.status FROM orders o JOIN crops c ON o.crop_id=c.id JOIN users u ON o.buyer_id=u.id ORDER BY o.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Crop Market</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            background: linear-gradient(120deg, #f8fafc 0%, #e0e7ff 100%);
            color: #22223b;
            min-height: 100vh;}
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.10);
            padding: 36px 32px 28px 32px;}
        h1 {
            color: #256029;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .stats-row {
            display: flex;
            gap: 24px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: #f1f5f9;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 24px 18px 18px 18px;
            flex: 1;
            min-width: 180px;
            text-align: center;
            position: relative;
        }
        .stat-card i {
            font-size: 2.2em;
            margin-bottom: 8px;
            color: #38b6ff;
        }
        .stat-card .stat-number {
            font-size: 2em;
            font-weight: 700;
            color: #256029;
        }
        .stat-card .stat-label {
            font-size: 1.08em;
            color: #3a5a40;
        }
        .dashboard-row {
            display: flex;
            gap: 24px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .card {
            background: #f1f5f9;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 22px 18px 16px 18px;
            flex: 1;
            min-width: 320px;
        }
        .card h2 {
            color: #3a5a40;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 1.15em;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #f9fafb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e7ff;
            text-align: left;
            font-size: 1em;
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
        .user-role {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.97em;
            font-weight: 500;
            background: #e0e7ff;
            color: #2563eb;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.97em;
            font-weight: 500;
            display: inline-block;
        }
        .status-badge.Pending { background: #fef9c3; color: #b45309; }
        .status-badge.Completed { background: #bbf7d0; color: #166534; }
        .status-badge.Cancelled { background: #fecaca; color: #991b1b; }
        .manage-links {
            margin-top: 18px;
            display: flex;
            gap: 18px;
        }
        .manage-links a {
            display: inline-block;
            padding: 10px 22px;
            background: linear-gradient(90deg, #38b6ff 0%, #4f8cff 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.05em;
            box-shadow: 0 2px 8px rgba(56, 182, 255, 0.08);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .manage-links a:hover {
            background: linear-gradient(90deg, #4f8cff 0%, #38b6ff 100%);
            box-shadow: 0 4px 16px rgba(56, 182, 255, 0.16);
        }
        @media (max-width: 900px) {
            .container { padding: 12px 2px; }
            .stats-row, .dashboard-row { flex-direction: column; gap: 12px; }
            .card, .stat-card { min-width: 0; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h1>Admin Dashboard</h1>
    <div class="stats-row">
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <div class="stat-number"><?= $total_users ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-user-tie"></i>
            <div class="stat-number"><?= $total_farmers ?></div>
            <div class="stat-label">Farmers</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-user"></i>
            <div class="stat-number"><?= $total_buyers ?></div>
            <div class="stat-label">Buyers</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-leaf"></i>
            <div class="stat-number"><?= $total_crops ?></div>
            <div class="stat-label">Crops Listed</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-shopping-cart"></i>
            <div class="stat-number"><?= $total_orders ?></div>
            <div class="stat-label">Orders</div>
        </div>
    </div>

    <div class="manage-links">
        <a href="users.php"><i class="fas fa-users-cog"></i> Manage Users</a>
        <a href="listings.php"><i class="fas fa-leaf"></i> Manage Crops</a>
        <a href="orders.php"><i class="fas fa-shopping-cart"></i> Manage Orders</a>
    </div>

    <div class="dashboard-row">
        <div class="card">
            <h2>Recent Users</h2>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
                <?php while($u = $recent_users->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="user-role"><?= ucfirst($u['role']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <div class="card">
            <h2>Recent Crops</h2>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Farmer</th>
                </tr>
                <?php while($c = $recent_crops->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= htmlspecialchars($c['type']) ?></td>
                    <td><?= htmlspecialchars($c['farmer']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <div class="card">
            <h2>Recent Orders</h2>
            <table>
                <tr>
                    <th>Crop</th>
                    <th>Buyer</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
                <?php while($o = $recent_orders->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($o['crop']) ?></td>
                    <td><?= htmlspecialchars($o['buyer']) ?></td>
                    <td><?= number_format($o['total_price']) ?> TZS</td>
                    <td>
                        <span class="status-badge <?= ucfirst($o['status']) ?>">
                            <?= ucfirst($o['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
