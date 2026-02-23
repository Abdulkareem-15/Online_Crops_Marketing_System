<?php
session_start();
require './db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

$buyer_id = $_SESSION['user']['id'];
$filter = $_GET['filter'] ?? 'all';

$whereClause = "WHERE o.buyer_id = ?";
switch ($filter) {
    case 'today':
        $whereClause .= " AND DATE(o.created_at) = CURDATE()";
        break;
    case 'month':
        $whereClause .= " AND MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())";
        break;
    case 'year':
        $whereClause .= " AND YEAR(o.created_at) = YEAR(CURDATE())";
        break;
}

$sql = "
    SELECT o.total_price, c.name as crop_name, o.created_at
    FROM orders o
    JOIN crops c ON o.crop_id = c.id
    $whereClause
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Purchase Reports</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .content {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.10);
            padding: 36px 32px 28px 32px;
        }
        h2 {
            color: #3a5a40;
            margin-bottom: 22px;
            font-weight: 700;
        }
        .filter-form {
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f1f5f9;
            padding: 14px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            max-width: 420px;
        }
        .filter-form label {
            font-weight: 600;
            color: #256029;
        }
        .filter-form select {
            padding: 8px 14px;
            font-size: 1em;
            border-radius: 7px;
            border: 1px solid #bcd0ee;
            background: #f7fafc;
            transition: border 0.2s;
        }
        .filter-form select:focus {
            border-color: #38b6ff;
            outline: none;
        }
        .summary {
            margin-top: 18px;
            font-size: 1.18em;
            font-weight: bold;
            color: #256029;
            background: #bbf7d0;
            padding: 12px 0;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(46, 204, 113, 0.08);
        }
        .charts {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 36px;
            justify-content: center;
        }
        .chart-card {
            background: #f1f5f9;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
            padding: 24px 18px 18px 18px;
            min-width: 320px;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        canvas {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            padding: 15px;
            max-width: 100%;
        }
        @media (max-width: 900px) {
            .content { padding: 12px 2px; }
            .charts { flex-direction: column; gap: 18px; }
            .chart-card { min-width: 0; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <h2>My Purchase Reports</h2>

    <form method="get" class="filter-form">
        <label for="filter">Filter by:</label>
        <select name="filter" id="filter" onchange="this.form.submit()">
            <option value="all" <?= $filter == 'all' ? 'selected' : '' ?>>All Time</option>
            <option value="today" <?= $filter == 'today' ? 'selected' : '' ?>>Today</option>
            <option value="month" <?= $filter == 'month' ? 'selected' : '' ?>>This Month</option>
            <option value="year" <?= $filter == 'year' ? 'selected' : '' ?>>This Year</option>
        </select>
    </form>

    <?php
    $total_spent = 0;
    $by_crop = [];
    $by_month = [];

    foreach ($orders as $order) {
        $total_spent += $order['total_price'];
        $crop = $order['crop_name'];
        $by_crop[$crop] = ($by_crop[$crop] ?? 0) + $order['total_price'];
        $month = date('Y-m', strtotime($order['created_at']));
        $by_month[$month] = ($by_month[$month] ?? 0) + $order['total_price'];
    }
    ?>

    <div class="summary">
        <?= count($orders) ? "Total Spent: " . number_format($total_spent) . " TZS" : "No purchases for this period." ?>
    </div>

    <?php if ($orders): ?>
    <div class="charts">
        <div class="chart-card">
            <canvas id="pieChart"></canvas>
        </div>
        <div class="chart-card">
            <canvas id="barChart"></canvas>
        </div>
    </div>

    <script>
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: <?= json_encode(array_keys($by_crop)) ?>,
                datasets: [{
                    data: <?= json_encode(array_values($by_crop)) ?>,
                    backgroundColor: ['#2b9348', '#55a630', '#80b918', '#aacc00', '#bfd200', '#38b6ff', '#4f8cff'],
                }]
            },
            options: {
                plugins: { 
                    title: { display: true, text: 'Spending by Crop', font: { size: 18 } },
                    legend: { position: 'bottom' }
                }
            }
        });

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($by_month)) ?>,
                datasets: [{
                    label: 'Spending (TZS)',
                    data: <?= json_encode(array_values($by_month)) ?>,
                    backgroundColor: '#2b9348'
                }]
            },
            options: {
                plugins: { 
                    title: { display: true, text: 'Spending by Month', font: { size: 18 } },
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
    <?php endif; ?>
</div>
</body>
</html>
