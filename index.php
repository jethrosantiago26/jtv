
<?php 

  session_start(); 

  if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.php");
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Exo&display=swap" rel="stylesheet">

    

</head>
<body>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container d-flex align-items-center">
        <!-- Logo (Left-Aligned) -->
        <a class="navbar-brand me-auto" href="index.php">
            <img src="images/jtv.png" alt="JTV Logo" id="logo" style="width: 120px; height: auto;">
        </a>

        <!-- Centered Navigation Links -->
        <div class="mx-auto">
            <ul class="navbar-nav d-flex flex-row gap-4">
                <li class="nav-item"><a class="nav-link fw-bold text-uppercase" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-bold text-uppercase" href="product_display.php">Product</a></li>
                <li class="nav-item"><a class="nav-link fw-bold text-uppercase" href="support.php">Support</a></li>
            </ul>
        </div>

        <!-- Right-Aligned Welcome & Logout -->
        <div class="ms-auto d-flex align-items-center">
            <?php if (isset($_SESSION['username'])) : ?>
                <span class="me-3 welcome-box">
                    Welcome, <strong><?php echo $_SESSION['username']; ?></strong>
                </span>
                <a href="index.php?logout='1'" class="btn btn-primary btn-sm px-3 fw-bold shadow rounded-pill">
                    Logout
                </a>
            <?php endif ?>
        </div>
    </div>
</nav>



<!--------- Image Banner ------>
<div class="text-center">
    <img src="images/banner.jpg" alt="Delicious KFC Banner" class="img-fluid" id="banner">
</div>
<!----- Order-Button-container ---->
<div class="order-button-container">
    <a href="product_display.php" class="btn btn-warning order-button">Order Now</a>
</div>

</p>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

