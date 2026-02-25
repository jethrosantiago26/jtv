<?php include('server.php'); ?>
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
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            <img src="images/jtv.png" alt="JTV Logo" id="logo" style="width: 500px; height: auto;">
        </a>

        <!-- Centered Navigation Links -->
        <div class="mx-auto">
            <ul class="navbar-nav text-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="product_display.php">Product</a></li>
                <li class="nav-item"><a class="nav-link" href="support.php">Support</a></li>
            </ul>
        </div>

        <!-- Right-Aligned Welcome & Logout -->
        <div class="d-flex align-items-center">
            <?php if (isset($_SESSION['username'])) : ?>
                <span class="welcome-box">
                    Welcome, <strong><?php echo $_SESSION['username']; ?></strong>
                </span>
                <a href="index.php?logout='1'" id="custom-logout-btn" class="btn btn-primary btn-sm px-3 fw-bold shadow rounded-pill">
                    Logout
                </a>
            <?php endif ?>
        </div>
    </div>
</nav>

    <div class="d-flex align-items-center justify-content-center" style="min-height: 90vh; margin-top: -30px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white text-center">
                        <h2>Register</h2>
                    </div>
                    <div class="card-body">
                        <form method="post" action="register.php">
                            <?php include('errors.php'); ?>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password_1" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_2" class="form-control">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" name="reg_user">Register</button>
                            </div>
                            <p class="text-center mt-3">
                                Already a member? <a href="login.php">Sign in</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<footer class="bg-dark text-white text-center py-3" style="margin-top: -30px;">
    <p>&copy; Live in J T V.</p>
</footer>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
