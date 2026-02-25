<?php
// search_suggestions.php - Handles AJAX requests for product search suggestions

// Start session and connect to database
session_start();
include('db_connection.php');

// Get the query term from the AJAX request
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Validate and sanitize input
$query = mysqli_real_escape_string($conn, $query);

// Only process if query has at least 2 characters
if (strlen($query) >= 2) {
    // Search in name, description, and category columns
    $suggestion_query = "SELECT DISTINCT name FROM product
                        WHERE name LIKE '%$query%' 
                        OR description LIKE '%$query%' 
                        OR category LIKE '%$query%' 
                        LIMIT 5";
    
    $result = mysqli_query($conn, $suggestion_query);
    
    $suggestions = array();
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $suggestions[] = $row['name'];
        }
    }
    
    // Return the results as JSON
    header('Content-Type: application/json');
    echo json_encode($suggestions);
} else {
    // Return empty array if query is too short
    echo json_encode([]);
}

mysqli_close($conn);
?>