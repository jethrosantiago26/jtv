<?php 
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // Initialize as an empty array
}
include("db_connection.php");

if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
    exit();
}
if (!isset($_SESSION['delivery_time'])) {
    $min_days = 7;
    $max_days = 45;
    $_SESSION['delivery_time'] = rand($min_days, $max_days) . " days"; // Store as a string with "days"
}

// Retrieve stored delivery time
$delivery_time = $_SESSION['delivery_time'];


$username = $_SESSION['username']; // Get logged-in username

// ✅ Fetch `user_id` from `users` table
$sql_user = "SELECT id FROM users WHERE username = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc();
$user_id = $user_data['id'] ?? null;

$stmt_user->close();

// ✅ Check if `user_id` was retrieved successfully
if (!$user_id) {
    die("Error: No user found with username '$username'.");
}

// ✅ Validate cart
$order_summary = $_SESSION['cart'] ?? [];

if (!empty($order_summary) && is_array($order_summary)) {

    // ✅ Calculate total amount
    $total_amount = 0;
    foreach ($order_summary as $cart_item) { 
        $total_amount += $cart_item['price'] * $cart_item['quantity'];
    }

    // ✅ Validate payment method
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    if (empty($payment_method)) {
        die("Invalid payment method.");
    }

    // ✅ Insert order into `orders` table
    $sql_order = "INSERT INTO orders (user_id, total_amount, payment_method, order_date) VALUES (?, ?, ?, NOW())";
    $stmt_order = $conn->prepare($sql_order);

    if ($stmt_order === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt_order->bind_param("ids", $user_id, $total_amount, $payment_method);
    $stmt_order->execute(); // ✅ Execute the prepared statement
    $stmt_order->close();

    $order_summary_display = $_SESSION['cart']; // Save order summary for display
    unset($_SESSION['cart']);  // ✅ Clear the cart after order placement
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">

</head>
<body>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg" style="background-color: white; border-bottom: 2px solid #ddd;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="images/jtv.png" alt="KFC Logo" id="logo" style="width: 500px; height: auto;">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto custom-navbar">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="product_display.php">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="support.php">Support</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="fw-bold display-4 text-center">Payment Successful</h1>

    <div class="card p-4 mt-3">
        <h3 class="text-center">Thank You for Your Order!</h3>
        <p class="text-center">Your order has been successfully placed.</p>
        <hr>
        <h4>Order Summary:</h4>
        <?php if (!empty($order_summary_display) && is_array($order_summary_display)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_summary_display as $cart_item): ?>
                    <tr>
                        <td><?= htmlspecialchars($cart_item['name']); ?></td>
                        <td>&#8369;<?= number_format($cart_item['price'], 2); ?></td>
                        <td><?= $cart_item['quantity']; ?></td>
                        <td>&#8369;<?= number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3 class="text-end">Total: &#8369;<?= number_format($total_amount, 2); ?></h3>
        <h5 class="text-primary text-center">
        Estimated Delivery Time: <?= htmlspecialchars($_SESSION['delivery_time']) ?>
    <?php else: ?>
        <p class="text-center text-danger">Your cart is empty.</p>
    <?php endif; ?>

    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
