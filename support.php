<?php 
session_start(); 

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

// Include database connection
include('db_connection.php'); // make sure this sets $conn

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($category)) {
        $errors[] = "Category is required";
    }

    if (empty($message)) {
        $errors[] = "Message is required";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, category, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $category, $message);

        if ($stmt->execute()) {
            header("Location: support.php?submitted=1");
            exit();
        } else {
            $errors[] = "Error saving your message. Please try again.";
        }

        $stmt->close();
    }
}

$success = isset($_GET['submitted']) && $_GET['submitted'] == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support - JTV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Exo&display=swap" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .content {
            flex: 1;
        }
        
        /* Centered contact box styling */
        .contact-box {
            background-color: rgb(255, 255, 255);
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            margin: 30px auto;
        }
        
        .contact-box h2 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }  
        
        .form-control {
            border: 2px solid #3c19bd;
            border-radius: 8px;
            font-size: 16px;
            padding: 10px;
            margin-bottom: 50px;
        }
        
        .form-label {
            color: #222;
            font-weight: bold;
        }
        
        .btn-primary {
            background: linear-gradient(to right,rgb(46, 32, 97),rgb(35, 30, 97));
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            padding: 12px;
            transition: 0.3s;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #3c19bd, #5648ff);
            transform: scale(1.05);
        }
        
        footer {
            background-color: #212529;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: auto;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="content">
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
                        <li class="nav-item"><a class="nav-link fw-bold text-uppercase active" href="support.php">Support</a></li>
                    </ul>
                </div>

                <!-- Right-Aligned Welcome & Logout -->
                <<div class="ms-auto d-flex align-items-center">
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

        <!-- Contact Form Box (Centered) -->
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="contact-box">
                        <h2>Need Help?</h2>
                        
                        <?php if (isset($success) && $success): ?>
                            <div class="alert alert-success">
                                Thank you for your feedback! We'll get back to you soon.
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($errors) && !empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="support.php">
                            <div class="mb-3">
                                <label class="form-label">Name (Optional)</label>
                                <input type="text" name="name" class="form-control" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="General" <?php echo (isset($_POST['category']) && $_POST['category'] == 'General') ? 'selected' : ''; ?>>General</option>
                                    <option value="Product Issue" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Product Issue') ? 'selected' : ''; ?>>Product Issue</option>
                                    <option value="Feature Request" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Feature Request') ? 'selected' : ''; ?>>Feature Request</option>
                                    <option value="Billing" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Billing') ? 'selected' : ''; ?>>Billing</option>
                                    <option value="Other" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" class="form-control" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="btn btn-primary w-50">Send Feedback</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>