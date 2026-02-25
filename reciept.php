<?php
session_start();

// Check if order details exist
if (!isset($_SESSION['payment_method']) || !isset($_SESSION['order_total']) || !isset($_SESSION['delivery_time'])) {
    echo "<h2 style='text-align:center; color:red;'>No order found. Redirecting...</h2>";
    header("refresh:3; url=index.php"); // Redirect after 3 seconds
    exit();
}

// Use stored delivery time
$delivery_time = $_SESSION['delivery_time'];
$order_total = $_SESSION['order_total'];
$payment_method = $_SESSION['payment_method'];

// Clear session after using the values
unset($_SESSION['cart']);
unset($_SESSION['order_total']);
unset($_SESSION['payment_method']);
unset($_SESSION['delivery_time']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You!</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #fff5e1;
            text-align: center;
        }
        .thank-you {
            font-family: 'Impact', sans-serif;
            font-size: 50px;
            color: rgb(60, 26, 214);
            text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.2);
        }
        .order-details {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="thank-you">THANK YOU FOR YOUR ORDER!</h1>
        <div class="order-details">
            <h3>Your Order Total: <strong>&#8369;<?= number_format($order_total, 2); ?></strong></h3>
            <p>Payment Method: <strong><?= htmlspecialchars($payment_method); ?></strong></p>
            <p>Estimated Delivery Time: <strong><?= $delivery_time; ?></strong></p>
            <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
        </div>
    </div>
</body>
</html>
