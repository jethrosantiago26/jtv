<?php
// Include database connection
require_once('server.php');

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];
    
    if (empty($username)) {
        $error = "Username is required";
    } elseif (empty($password)) {
        $error = "Password is required";
    } else {
        // Check if it's the admin account (hardcoded admin check)
        if ($username === 'admin' && $password === '1234') {
            // Set admin session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            // Redirect to admin page
            header("Location: admin_products.php");
            exit();
        } else {
            // Regular user authentication from database
            // Use prepared statement to prevent SQL injection
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                // Verify password (using MD5 to match existing system)
                // NOTE: In a production system, you should use password_hash/password_verify instead
                if (md5($password) === $user['password']) {
                    // Set user session
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $user['role'] ?? 'user';
                    
                    // Regenerate session ID for security
                    session_regenerate_id(true);
                    
                    // Check user role and redirect accordingly
                    if (isset($user['role']) && $user['role'] === 'admin') {
                        header("Location: admin_products.php");
                    } else {
                        header("Location: index.php");
                    }
                    exit();
                } else {
                    $error = "Invalid username or password";
                }
            } else {
                $error = "Invalid username or password";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JTV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Exo&display=swap" rel="stylesheet">
</head>


<!-- Image Below Navbar -->
<div class="text-center">
    <img src="images/banner.jpg" alt="jtv" class="img-fluid" id="banner">
</div>

<!-- Login Form Section -->
<div class="col-md-4 mx-auto mt-5">
    <div class="card login-card">
        <div class="card-body">
            <form method="post" action="login.php">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary" name="login_user">Login</button>
                </div>
                <p class="text-center mt-3">
                    Not yet a member? <a href="register.php" class="text-primary fw-bold">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3" style="margin-top: 450px;">
    <p>&copy; Live in J T V.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>