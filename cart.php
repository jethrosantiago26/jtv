<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$product_stock = [];
if (!empty($_SESSION['cart'])) {
    $item_ids = implode(',', array_keys($_SESSION['cart']));
    
    // Fetch stock data
    $query = "SELECT id, stock FROM product WHERE id IN ($item_ids)";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $product_stock[$row['id']] = $row['stock'];
    }
}
if (isset($_POST['increase_quantity'])) {
    $item_id = $_POST['item_id'];

    // Fetch stock data from the database
    $query = "SELECT stock FROM product WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $stock = $row['stock'];

        // Check if stock is available
        if ($_SESSION['cart'][$item_id]['quantity'] < $stock) {
            $_SESSION['cart'][$item_id]['quantity']++;

            // Reduce stock in database
            $update_stock_query = "UPDATE product SET stock = stock - 1 WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_stock_query);
            mysqli_stmt_bind_param($update_stmt, "i", $item_id);
            mysqli_stmt_execute($update_stmt);
        } else {
            $_SESSION['error'] = "Error: Only " . $stock . " left in stock.";
        }
    } else {
        $_SESSION['error'] = "Error: Unable to fetch stock information.";
    }

    header("Location: cart.php");
    exit();
}


    if (isset($_POST['decrease_quantity'])) {
        $item_id = $_POST['item_id'];
    
        // Check if item exists in the cart
        if (isset($_SESSION['cart'][$item_id])) {
            // Prevent quantity from going below 1
            if ($_SESSION['cart'][$item_id]['quantity'] > 1) {
                $_SESSION['cart'][$item_id]['quantity']--;
    
                // Increase stock in the database
                $update_stock_query = "UPDATE product SET stock = stock + 1 WHERE id = ?";
                $update_stmt = mysqli_prepare($conn, $update_stock_query);
                mysqli_stmt_bind_param($update_stmt, "i", $item_id);
                mysqli_stmt_execute($update_stmt);
            } else {
                $_SESSION['error'] = "Error: Cannot reduce quantity below 1.";
            }
        } else {
            $_SESSION['error'] = "Error: Item not found in cart.";
        }
    
        header("Location: cart.php");
        exit();
    }
    
    
    if (isset($_POST['remove_item'])) {
        $item_id = $_POST['item_id'];
    
        // Get the quantity before removal
        $quantity_removed = $_SESSION['cart'][$item_id]['quantity'];
    
        // Restore stock in database
        $update_stock_query = "UPDATE product SET stock = stock + ? WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_stock_query);
        mysqli_stmt_bind_param($update_stmt, "ii", $quantity_removed, $item_id);
        mysqli_stmt_execute($update_stmt);
    
        // Remove item from session cart
        unset($_SESSION['cart'][$item_id]);
    
        header("Location: cart.php");
        exit();
    }
          





// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $cart_item) {
    $total += $cart_item['price'] * $cart_item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #01152d; border-bottom: 2px solid #ddd;">
        <div class="container">
            <a class="navbar-brand" href="product_display.php">
                <img src="images/banner.jpg" alt="JTV Banner" class="img-fluid" id="banner" style="border-bottom: 2px solid #01152d;">
            </a>
        </div>
    </nav>
    <div class="container mt-4 text-center">
        <h1 class="fw-bold display-4">Your Cart</h1>
    </div>

    <div class="container mt-3">
        <table class="table table-bordered text-center">
            <thead class="table-primary">
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $item_id => $cart_item): ?>
                        <tr>
                            <td><?= htmlspecialchars($cart_item['name']); ?></td>
                            <td>&#8369;<?= number_format($cart_item['price'], 2); ?></td>
                            <td><?= $cart_item['quantity']; ?></td>
                            <td>&#8369;<?= number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></td>
                            <td>
                                <form method="post" class="d-flex align-items-center justify-content-center">
                                    <input type="hidden" name="item_id" value="<?= $item_id; ?>">
                                    <button type="submit" name="decrease_quantity" class="btn btn-danger btn-sm w-25">-</button>
                                    <input type="number" name="quantity" value="<?= $cart_item['quantity']; ?>" min="1" class="form-control text-center mx-1" style="width: 60px;">
                                    <button type="submit" name="increase_quantity" class="btn btn-primary btn-sm w-25">+</button>
                                    <button type="submit" name="remove_item" class="btn btn-warning btn-sm ms-2">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Your cart is empty.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <h3 class="text-end">Total: &#8369;<?= number_format($total, 2); ?></h3>

        <div class="text-center">
            <a href="product_display.php" class="btn btn-secondary">Continue Shopping</a>
            
            <?php if (!empty($_SESSION['cart'])): ?>
                <a href="checkout.php" class="btn btn-warning">Proceed to Checkout</a>
            <?php endif; ?>
        </div>
    </div>
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <p>&copy; Live in J T V.</p>
    </footer>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger text-center">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
