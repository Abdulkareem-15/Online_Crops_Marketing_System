

<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Handle suspend/activate
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
    if ($user) {
        $suspended = isset($user['suspended']) && $user['suspended'] ? 0 : 1;
        // Add suspended column if not exists
        $conn->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS suspended TINYINT(1) DEFAULT 0");
        $conn->query("UPDATE users SET suspended=$suspended WHERE id=$id");
    }
    header("Location: users.php");
    exit();
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit();
}

// Fetch users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Crop Market</title>
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            background: linear-gradient(120deg, #f8fafc 0%, #e0e7ff 100%);
            color: #22223b;
            min-height: 100vh;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.10);
            padding: 36px 32px 28px 32px;
        }
        h1 {
            color: #256029;
            margin-bottom: 18px;
            font-weight: 700;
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
            padding: 12px 14px;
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
        .actions {
            display: flex;
            gap: 8px;
        }
        .actions a, .actions button {
            padding: 6px 14px;
            border-radius: 7px;
            border: none;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            transition: background 0.2s;
        }
        .edit-btn { background: #38b6ff; }
        .edit-btn:hover { background: #2563eb; }
        .suspend-btn { background: #e67e22; }
        .suspend-btn:hover { background: #b45309; }
        .activate-btn { background: #27ae60; }
        .activate-btn:hover { background: #166534; }
        .delete-btn { background: #e74c3c; }
        .delete-btn:hover { background: #991b1b; }
        .suspended {
            background: #ffeaea;
            color: #e74c3c;
        }
        @media (max-width: 900px) {
            .container { padding: 12px 2px; }
            th, td { padding: 10px 6px; font-size: 0.97em; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h1>Manage Users</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($u = $users->fetch_assoc()): ?>
        <tr class="<?= isset($u['suspended']) && $u['suspended'] ? 'suspended' : '' ?>">
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="user-role"><?= ucfirst($u['role']) ?></span></td>
            <td>
                <?php if (isset($u['suspended']) && $u['suspended']): ?>
                    <span style="color:#e74c3c;">Suspended</span>
                <?php else: ?>
                    <span style="color:#27ae60;">Active</span>
                <?php endif; ?>
            </td>
            <td class="actions">
                <!-- Edit action (link to edit page, not implemented here) -->
                <a class="edit-btn" href="edit_user.php?id=<?= $u['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                <!-- Suspend/Activate -->
                <?php if (isset($u['suspended']) && $u['suspended']): ?>
                    <a class="activate-btn" href="users.php?toggle=1&id=<?= $u['id'] ?>" onclick="return confirm('Activate this user?')"><i class="fas fa-check"></i> Activate</a>
                <?php else: ?>
                    <a class="suspend-btn" href="users.php?toggle=1&id=<?= $u['id'] ?>" onclick="return confirm('Suspend this user?')"><i class="fas fa-ban"></i> Suspend</a>
                <?php endif; ?>
                <!-- Delete -->
                <a class="delete-btn" href="users.php?delete=1&id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i> Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
// filepath: c:\wamp64\www\crop_market\users.php