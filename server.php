<?php
// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables for registration/login
$username = "";
$email = "";
$errors = array();
// Set a reasonable memory limit
// Only increase if absolutely necessary - 256M should be plenty for most web applications
ini_set('memory_limit', '256M');

// Database connection parameters
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'jtv';

// Create connection with error handling
$db = null;
try {
    $db = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    
    // Check connection
    if (!$db) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }
    
    // Set charset to ensure proper encoding
    mysqli_set_charset($db, 'utf8mb4');
    
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    // For production, show a user-friendly message instead of technical details
    // die("We're experiencing technical difficulties. Please try again later.");
    die("Database connection error: " . $e->getMessage());
}

// Function to safely query the database with query parameter limits
function safe_query($db, $query, $params = [], $limit = 1000) {
    // Add LIMIT clause to SELECT queries if not already present
    if (stripos($query, 'SELECT') === 0 && stripos($query, 'LIMIT') === false) {
        $query .= " LIMIT $limit";
    }
    
    $stmt = $db->prepare($query);
    if (!$stmt) {
        error_log("Query preparation failed: " . $db->error . " for query: $query");
        return false;
    }
    
    if (!empty($params)) {
        // Determine types string (s for string, i for integer, d for double, b for blob)
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } elseif (is_string($param)) {
                $types .= 's';
            } else {
                $types .= 'b';
            }
        }
        
        // Bind parameters dynamically
        $stmt->bind_param($types, ...$params);
    }
    
    // Execute and get results
    if (!$stmt->execute()) {
        error_log("Query execution failed: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

// Helper function to fetch data with memory efficiency
function fetch_data($db, $query, $params = [], $limit = 1000) {
    $result = safe_query($db, $query, $params, $limit);
    if (!$result) {
        return [];
    }
    
    $data = [];
    // Fetch one row at a time to prevent loading everything into memory at once
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        
        // Free up memory as we go
        if (count($data) % 100 === 0) {
            gc_collect_cycles(); // Help PHP garbage collector
        }
    }
    
    $result->free();
    return $data;
}

// Cleanup function to be called at script end
function cleanup_db($db) {
    if ($db && $db instanceof mysqli) {
        mysqli_close($db);
    }
}
// Registration logic
if (isset($_POST['reg_user'])) {
    // Get and sanitize form values
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

    // Form validation
    if (empty($username)) { array_push($errors, "Username is required"); }
    if (empty($email)) { array_push($errors, "Email is required"); }
    if (empty($password_1)) { array_push($errors, "Password is required"); }
    if ($password_1 != $password_2) {
        array_push($errors, "The two passwords do not match");
    }

    // Check if username already exists in database
    $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email' LIMIT 1";
    $result = mysqli_query($db, $user_check_query);
    $user = mysqli_fetch_assoc($result);
  
    if ($user) {
        if ($user['username'] === $username) {
            array_push($errors, "Username already exists");
        }
        if ($user['email'] === $email) {
            array_push($errors, "Email already exists");
        }
    }

    // Register user if there are no errors
    if (count($errors) == 0) {
        // Consider using password_hash() instead of md5 for better security
        $password = md5($password_1); // Encrypt password
        
        $query = "INSERT INTO users (username, email, password) 
                  VALUES('$username', '$email', '$password')";
        mysqli_query($db, $query);
        
        $_SESSION['username'] = $username;
        $_SESSION['success'] = "You are now logged in";
        header('location: index.php');
    }
}

// Login logic
if (isset($_POST['login_user'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (empty($username)) {
        array_push($errors, "Username is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    if (count($errors) == 0) {
        $password = md5($password);
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $results = mysqli_query($db, $query);
        
        if (mysqli_num_rows($results) == 1) {
            $_SESSION['username'] = $username;
            $_SESSION['success'] = "You are now logged in";
            header('location: index.php');
        } else {
            array_push($errors, "Wrong username/password combination");
        }
    }
}

// Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
}
// Register shutdown function to ensure cleanup
register_shutdown_function('cleanup_db', $db);

// Error handling for the rest of the application
function handle_error($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    
    // Only show minimal error information in production
    if (in_array($errno, [E_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR])) {
        echo "An application error occurred. Please try again later.";
        exit(1);
    }
    
    // Return true to prevent PHP's default error handler
    return true;
}

// Set custom error handler
set_error_handler('handle_error', E_ALL & ~E_NOTICE & ~E_WARNING);

// This will help prevent memory issues by ensuring large unused variables are freed
gc_enable();