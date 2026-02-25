<?php 
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php"); 
    exit();
}
    include 'db_connection.php'; 
    $query = "SELECT orders.id, orders.user_id, users.username, orders.total_amount, orders.payment_method, orders.created_at, orders.status 
    FROM orders 
    JOIN users ON orders.user_id = users.id 
    ORDER BY orders.created_at DESC";
        $result = $conn->query($query);
        if (!$result) {
            die("Error retrieving orders: " . $conn->error);
        }
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }
        
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
        $order_id = $_POST['order_id'];
         $new_status = $_POST['status'];
            $update_query = "UPDATE orders SET status = ? WHERE id = ?";
              $stmt = $conn->prepare($update_query);
                  $stmt->bind_param("si", $new_status, $order_id);
                      $stmt->execute();

    header("Location: admin_stocks.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;700&display=swap" rel="stylesheet">

    <link rel="shortcut icon" type="image/x-icon" href="images/kfd.ico">
</head>
<body>

<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="admin_stocks.php">
            <img src="images/jtv.png" alt="KFC Logo" id="logo" style="width: 500px; height: auto;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto custom-navbar">
                <li class="nav-item">
                    <a class="nav-link" href="admin_products.php">Manage Stocks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_help.php">Support List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    h1 {
        text-align:center;
        font-family: 'Exo', sans-serif;
        color:#bd112d;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container mt-4">
    <h1 class="text-center text-primary">Manage Product Stock</h1>
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Order Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td>&#8369;<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td><?php echo $row['payment_method']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        
                        <td>
                        <form action="admin_stocks.php" method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="update_status" value="true"> <!-- Add this -->

                            <div class="status-container">
                                <select name="status">
                                    <option value="Processing" <?php if ($row['status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                                    <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Completed" <?php if ($row['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                    <option value="Cancelled" <?php if ($row['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                </select>
                                <button type="submit">Update</button>
                            </div>
                        </form>
                        </td>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Completed'): ?>
                                <span style="font-size: 24px; color: green;">✅</span>
                            <?php elseif ($row['status'] == 'Cancelled'): ?>
                                <span style="font-size: 24px; color: red;">❌</span>
                            <?php elseif ($row['status'] == 'Processing'): ?>
                                <span style="font-size: 24px; color: orange;">⏳</span> <!-- Hourglass for Processing -->
                            <?php elseif ($row['status'] == 'Pending'): ?>
                                <span style="font-size: 24px; color: blue;">🕒</span> <!-- Clock for Pending -->
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-4">
    <p>&copy; Live in J T V.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
