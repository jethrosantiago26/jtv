<?php 
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); 
    exit();
}

include 'db_connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
    foreach ($_POST['stock'] as $item_id => $new_stock) {
        if (is_numeric($new_stock) && $new_stock >= 0) {
            $update_query = "UPDATE product SET stock = ? WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ii", $new_stock, $item_id);
            $stmt->execute();
            $stmt->close(); // Close statement after execution
        }
    }
    header("Location: admin_products.php"); 
    exit();
}


$query = "SELECT * FROM product ORDER BY id ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Stock</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: white;
            border-bottom: 2px solid #ddd;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .container {
            max-width: 1100px;
        }
        h1 {
            font-family: 'Exo', sans-serif;
            color:#bd112d;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }
        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 5px 15px rgba(46, 46, 46, 0.1);
        }
        .table th {
            background-color:rgb(53, 49, 49);
            color: white;
            font-size: 1.1rem;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s;
        }
        .btn-primary {
            background-color:#d9534f;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color:#bd112d;
        }
        footer {
            background: #343a40;
            color: white;
            padding: 15px 0;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="admin_stocks.php">
            <img src="images/jtv.png" alt="KFC Logo" id="logo" style="width: 500px; height: auto;">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="admin_stocks.php">Manage Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_help.php">Support List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="login.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<form method="post" action="admin_products.php">
    <table class="table table-bordered table-hover text-center">
        <thead>
            <tr>
                <th>Item ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock Quantity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>&#8369;<?php echo number_format($row['price'], 2); ?></td>
                    <td>
                        <input type="number" name="stock[<?php echo $row['id']; ?>]" 
                               value="<?php echo $row['stock']; ?>" 
                               min="0" required class="form-control text-center">
                    </td>
                    <td>
                        <button type="submit" name="update_stock" class="btn-update">Update</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</form>

<footer>
    <p>&copy; Live in J T V.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
