<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../index.php");
    exit();
}

require './db.php';
$result = $conn->query("SELECT c.*, u.name as farmer_name FROM crops c JOIN users u ON c.farmer_id = u.id ORDER BY c.created_at DESC");
$crops = [];
while ($row = $result->fetch_assoc()) {
    $crops[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Browse Crops</title>
    <link rel="stylesheet" href="./assets/sidebar.css">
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
        .search-box {
            margin-bottom: 18px;
            padding: 12px 16px;
            width: 320px;
            font-size: 1.08em;
            border: 1px solid #bcd0ee;
            border-radius: 8px;
            background: #f7fafc;
            transition: border 0.2s;
        }
        .search-box:focus {
            border-color: #38b6ff;
            outline: none;
        }
        .crop-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 10px;
            background: #f9fafb;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.06);
        }
        .crop-table th, .crop-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e0e7ff;
            text-align: left;
            font-size: 1.04em;
        }
        .crop-table th {
            background: #e0e7ff;
            color: #2563eb;
            font-weight: 600;
        }
        .crop-table tr:last-child td {
            border-bottom: none;
        }
        .crop-table tr:hover {
            background: #e0f2fe;
        }
        .crop-img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            background: #e0e7ff;
            border: 2px solid #e0e7ff;
        }
        .order-form {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .order-form button {
            padding: 7px 16px;
            background: linear-gradient(90deg, #38b6ff 0%, #4f8cff 100%);
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: 600;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(56, 182, 255, 0.08);
        }
        .order-form button:hover {
            background: linear-gradient(90deg, #4f8cff 0%, #38b6ff 100%);
            box-shadow: 0 4px 16px rgba(56, 182, 255, 0.16);
        }
        .quantity-input {
            width: 70px;
            padding: 7px 8px;
            border: 1px solid #bcd0ee;
            border-radius: 7px;
            font-size: 1em;
            background: #f7fafc;
            transition: border 0.2s;
        }
        .quantity-input:focus {
            border-color: #38b6ff;
            outline: none;
        }
        .pagination {
            margin-top: 18px;
            text-align: center;
        }
        .pagination button {
            margin: 0 3px;
            padding: 7px 14px;
            border: 1px solid #bcd0ee;
            background: #f1f5f9;
            color: #2563eb;
            border-radius: 7px;
            font-weight: 600;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .pagination button.active,
        .pagination button:hover {
            background-color: #38b6ff;
            color: white;
        }
        @media (max-width: 900px) {
            .content { padding: 12px 2px; }
            .crop-table th, .crop-table td { padding: 10px 6px; font-size: 0.97em; }
            .search-box { width: 100%; }
        }
        @media (max-width: 600px) {
            .crop-table, thead, tbody, th, td, tr { display: block; }
            .crop-table th { text-align: left; }
            .crop-table tr { margin-bottom: 18px; }
            .crop-table td { border-bottom: none; }
        }
    </style>
</head>
<body>
<?php include './sidebar.php'; ?>

<div class="content">
    <h2>Available Crops</h2>
    <input type="text" id="search" class="search-box" placeholder="Search by name or type...">

    <table class="crop-table" id="cropTable">
        <thead>
            <tr>
                <th>Image</th>
                <th>Crop</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Price per 1kg</th>
                <th>Farmer</th>
                <th>Order</th>
            </tr>
        </thead>
        <tbody id="cropBody">
            <!-- Rows injected by JS -->
        </tbody>
    </table>

    <div class="pagination" id="pagination"></div>
</div>

<script>
    const crops = <?php echo json_encode($crops); ?>;
    const rowsPerPage = 10;
    let currentPage = 1;

    function renderTable(page = 1, search = '') {
        const tbody = document.getElementById('cropBody');
        const filtered = crops.filter(c =>
            c.name.toLowerCase().includes(search) ||
            c.type.toLowerCase().includes(search)
        );

        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const pageCrops = filtered.slice(start, end);

        tbody.innerHTML = pageCrops.map(row => `
            <tr>
                <td>
                    ${row.image ? `<img src="${row.image}" class="crop-img">` : '<span style="color:#888;">No image</span>'}
                </td>
                <td>${row.name}</td>
                <td>${row.type}</td>
                <td>${row.quantity} Kg</td>
                <td>${Number(row.price).toLocaleString()} TZS</td>
                <td>${row.farmer_name}</td>
                <td>
                    <form action="place_order.php" method="GET" class="order-form">
                        <input type="hidden" name="crop_id" value="${row.id}">
                        <input type="hidden" name="price" value="${row.price}">
                        <input type="number" name="quantity" min="1" max="${row.quantity}" class="quantity-input" placeholder="Qty" required>
                        <button type="submit">Order</button>
                    </form>
                </td>
            </tr>
        `).join('');

        renderPagination(filtered.length, page);
    }

    function renderPagination(total, page) {
        const totalPages = Math.ceil(total / rowsPerPage);
        const pagination = document.getElementById('pagination');
        pagination.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
            pagination.innerHTML += `<button class="${i === page ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
        }
    }

    function changePage(page) {
        currentPage = page;
        renderTable(page, document.getElementById('search').value.toLowerCase());
    }

    document.getElementById('search').addEventListener('input', function () {
        renderTable(1, this.value.toLowerCase());
    });

    // Initial load
    renderTable();
</script>
</body>
</html>
// filepath: c:\wamp64\www\crop_market\browse_crops.php
