<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

// Redirect if the cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $cart_item) {
    $total += $cart_item['price'] * $cart_item['quantity'];
}

// Set delivery time only if it is not already set
if (!isset($_SESSION['delivery_time'])) {
    $min_days = 2;
    $max_days = 5;
    $_SESSION['delivery_time'] = rand($min_days, $max_days) . " weeks"; // Store as a string with "days"
}

// Retrieve stored delivery time
$delivery_time = $_SESSION['delivery_time'];

// Ensure order details exist
$_SESSION['order_total'] = $total ?? 0;  // Store total amount in session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">

    <!-- Your Custom Styles -->
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg" style="background-color: #01152d; border-bottom: 2px solid #ddd;">
        <div class="container">
            <a class="navbar-brand" href="">
                <img src="images/banner.jpg" alt="JTV Banner" class="img-fluid" id="banner" style="border-bottom: 2px solid #01152d;">
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="fw-bold display-4 text-center">Checkout</h1>

        <div class="card p-4 mt-3">
        <h3  class="text-center">Order Summary</h3>
        <table class="table table-bordered text-center">
        <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $cart_item): ?>
                        <tr> <!-- Open the row inside the loop -->
                            <td><?= htmlspecialchars($cart_item['name']); ?></td>
                            <td>&#8369;<?= number_format($cart_item['price'], 2); ?></td>
                            <td><?= $cart_item['quantity']; ?></td>
                            <td>&#8369;<?= number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></td>
                        </tr> <!-- Close the row after all <td> elements -->
                    <?php endforeach; ?>
                <?php endif; ?>

                </tbody>
            </table>
            <h3 class="text-end">Total: &#8369;<?= number_format($total, 2); ?></h3>
            <h5 class="text-primary text-center">
                Estimated Delivery Time: <?= htmlspecialchars($_SESSION['delivery_time']) ?>
            </h5>



        </div>

    <div class="card p-4 mt-3">
        <h3 class="text-center">Select Payment Method</h3>
            <form action="finalize_payment.php" method="post">
                <div class="mb-3">
                    <select name="payment_method" class="form-control" required>
                        <option value="" disabled selected>Select a payment option</option>
                        <option value="COD">Cash</option>
                    </select>
                </div>
                <input type="hidden" name="total_amount" value="<?= $total ?>">
                <button type="submit" class="btn btn-success w-100">Confirm Payment</button>
                <button onclick="history.back()" class = "btn btn-danger w-100">Cancel</button>
            </form>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <p>&copy; Live in J T V.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
