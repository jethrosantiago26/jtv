<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include('db_connection.php'); // Ensure this file contains your correct database connection

// Initialize filters
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$ram_filter = isset($_GET['ram']) ? $_GET['ram'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$sort_option = isset($_GET['sort']) ? $_GET['sort'] : ''; // New sorting parameter

// Get all categories and RAM values for the filter dropdowns
$categories_result = mysqli_query($conn, "SELECT DISTINCT category FROM product");
$ram_result = mysqli_query($conn, "SELECT DISTINCT RAM FROM product");

// Construct SQL query with filters and search
$query = "SELECT * FROM product WHERE 1";
if ($category_filter) {
    $query .= " AND category = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
}
if ($ram_filter) {
    $query .= " AND RAM = '" . mysqli_real_escape_string($conn, $ram_filter) . "'";
}
if ($search_query) {
    $query .= " AND (
        name LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%' OR 
        description LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%' OR
        category LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%'
    )";
}

// Add sorting options
if ($sort_option == 'price_asc') {
    $query .= " ORDER BY price ASC";
} elseif ($sort_option == 'price_desc') {
    $query .= " ORDER BY price DESC";
}

$result = mysqli_query($conn, $query);

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $item_id = $_POST['id'];
    $item_name = $_POST['name'];
    $item_price = $_POST['price'];

    // Check stock availability
    $stock_query = "SELECT stock FROM product WHERE id = '$item_id'";
    $stock_result = mysqli_query($conn, $stock_query);
    $stock_row = mysqli_fetch_assoc($stock_result);
    
    if ($stock_row['stock'] > 0) {
        // Check if item is already in the cart
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity'] += 1; // Increase quantity
        } else {
            $_SESSION['cart'][$item_id] = [
                'name' => $item_name,
                'price' => $item_price,
                'quantity' => 1
            ];
        }
        
        // Reduce stock after adding to cart
        $new_stock = $stock_row['stock'] - 1;
        $update_stock_query = "UPDATE product SET stock = '$new_stock' WHERE id = '$item_id'";
        mysqli_query($conn, $update_stock_query);

        header("Location: cart.php");
        exit();
    } else {
        // Redirect back with an error message
        $_SESSION['error'] = "This item is out of stock!";
        header("Location: product_display.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog - JTV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Exo&display=swap" rel="stylesheet">
    <style>
        /* Custom CSS for search suggestions */
        .search-container {
            position: relative;
        }
        #search-suggestions {
            position: absolute;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            display: none;
        }
        .suggestion-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        .suggestion-item:hover {
            background-color: #f8f9fa;
        }
        .suggestion-item:last-child {
            border-bottom: none;
        }
        
        /* Enhanced Product Card Styling */
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.125);
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .product-image-container {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        
        .product-image-container img {
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s;
        }
        
        .product-card:hover .product-image-container img {
            transform: scale(1.05);
        }
        
        .card-title {
            font-weight: 600;
            margin-bottom: 15px;
            height: 48px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: #212529;
        }
        
        .stock-tag {
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .specs-tag {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .specs-tag .badge {
            font-weight: 500;
        }
        
        .btn-cart {
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.3s;
            border-radius: 4px;
        }
        
        .btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Add to cart button animation */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
            }
        }
        
        .btn-primary.btn-cart {
            animation: pulse 2s infinite;
        }
        
        /* Sort button styling */
        .sort-dropdown .dropdown-item.active {
            background-color: #0d6efd;
            color: white;
        }
    </style>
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

<!-- Search Bar with Suggestions -->
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="GET" action="product_display.php" class="d-flex">
                <div class="search-container flex-grow-1 me-2">
                    <input type="text" name="search" id="search-input" class="form-control" 
                           placeholder="Search products..." value="<?= htmlspecialchars($search_query); ?>" autocomplete="off">
                    <div id="search-suggestions"></div>
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>
</div>

<!-- Filters with Sort Options -->
<div class="container mt-3">
    <form method="GET" class="mb-4">
        <div class="row justify-content-center">
            <div class="col-md-3">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php mysqli_data_seek($categories_result, 0); ?>
                    <?php while ($cat = mysqli_fetch_assoc($categories_result)) : ?>
                        <option value="<?= htmlspecialchars($cat['category']); ?>" <?= ($category_filter == $cat['category']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['category']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="ram" class="form-control">
                    <option value="">All RAM</option>
                    <?php mysqli_data_seek($ram_result, 0); ?>
                    <?php while ($ram = mysqli_fetch_assoc($ram_result)) : ?>
                        <option value="<?= htmlspecialchars($ram['RAM']); ?>" <?= ($ram_filter == $ram['RAM']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($ram['RAM']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-control">
                    <option value="">Sort By</option>
                    <option value="price_asc" <?= ($sort_option == 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_desc" <?= ($sort_option == 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Apply</button>
            </div>
            <div class="col-md-2">
                <a href="product_display.php" class="btn btn-secondary w-100">Reset</a>
            </div>
        </div>
        
        <!-- Preserve search term when filtering -->
        <?php if ($search_query): ?>
            <input type="hidden" name="search" value="<?= htmlspecialchars($search_query); ?>">
        <?php endif; ?>
    </form>
</div>

<!-- Display current sorting and filters summary -->
<div class="container">
    <div class="d-flex flex-wrap align-items-center mb-3">
        <?php if ($sort_option || $category_filter || $ram_filter || $search_query): ?>
            <div class="me-2">
                <strong>Current filters:</strong>
            </div>
            <?php if ($sort_option): ?>
                <span class="badge bg-info text-dark me-2">
                    Sort: <?= ($sort_option == 'price_asc') ? 'Price: Low to High' : 'Price: High to Low'; ?>
                </span>
            <?php endif; ?>
            <?php if ($category_filter): ?>
                <span class="badge bg-info text-dark me-2">
                    Category: <?= htmlspecialchars($category_filter); ?>
                </span>
            <?php endif; ?>
            <?php if ($ram_filter): ?>
                <span class="badge bg-info text-dark me-2">
                    RAM: <?= htmlspecialchars($ram_filter); ?>
                </span>
            <?php endif; ?>
            <?php if ($search_query): ?>
                <span class="badge bg-info text-dark me-2">
                    Search: "<?= htmlspecialchars($search_query); ?>"
                </span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Display error message if any -->
<?php if (isset($_SESSION['error'])): ?>
    <div class="container mt-3">
        <div class="alert alert-danger">
            <?= $_SESSION['error']; ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Product Display -->
<div class="container mt-4">
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 product-card">
                        <div class="product-image-container">
                            <img src="images/<?= htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']); ?>">
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center"><?= htmlspecialchars($row['name']); ?></h5>
                            
                            <div class="product-details mt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="price-tag">&#8369;<?= number_format($row['price'], 2); ?></span>
                                    <span class="stock-tag <?= ($row['stock'] > 0) ? 'text-success' : 'text-danger'; ?>">
                                        <?= ($row['stock'] > 0) ? "In Stock: " . $row['stock'] : "Out of Stock"; ?>
                                    </span>
                                </div>
                                
                                <?php if (!empty($row['RAM'])): ?>
                                <div class="specs-tag mb-2">
                                    <span class="badge bg-light text-dark">RAM: <?= htmlspecialchars($row['RAM']); ?></span>
                                    <?php if (!empty($row['category'])): ?>
                                    <span class="badge bg-light text-dark"><?= htmlspecialchars($row['category']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-auto pt-3 text-center">
                                <?php if ($row['stock'] > 0): ?>
                                    <form method="post" action="product_display.php" class="cart-form">
                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                        <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']); ?>">
                                        <input type="hidden" name="price" value="<?= $row['price']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-cart w-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart-plus me-2" viewBox="0 0 16 16">
                                                <path d="M9 5.5a.5.5 0 0 0-1 0V7H6.5a.5.5 0 0 0 0 1H8v1.5a.5.5 0 0 0 1 0V8h1.5a.5.5 0 0 0 0-1H9V5.5z"/>
                                                <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 0h7a2 2 0 1 0 0 0h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                            </svg>
                                            Add to Cart
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100" disabled>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle me-2" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                        </svg>
                                        Out of Stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No products found matching your criteria. Try a different search or filter.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-4">
    <p>&copy; Live in J T V.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Search suggestions script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const suggestionsContainer = document.getElementById('search-suggestions');
    
    // Add event listener for input in search box
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        // Clear suggestions if input is empty
        if (query.length < 2) {
            suggestionsContainer.innerHTML = '';
            suggestionsContainer.style.display = 'none';
            return;
        }
        
        // Fetch suggestions from server
        fetch('search_suggestions.php?query=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                suggestionsContainer.innerHTML = '';
                
                if (data.length > 0) {
                    // Display suggestions
                    data.forEach(suggestion => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.textContent = suggestion;
                        
                        // When a suggestion is clicked, update the search input and submit the form
                        div.addEventListener('click', function() {
                            searchInput.value = this.textContent;
                            suggestionsContainer.style.display = 'none';
                            searchInput.form.submit();
                        });
                        
                        suggestionsContainer.appendChild(div);
                    });
                    
                    suggestionsContainer.style.display = 'block';
                } else {
                    suggestionsContainer.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error fetching suggestions:', error);
            });
    });
    
    // Hide suggestions when clicking outside
    document.addEventListener('click', function(event) {
        if (!searchInput.contains(event.target) && !suggestionsContainer.contains(event.target)) {
            suggestionsContainer.style.display = 'none';
        }
    });
    
    // Handle keyboard navigation for suggestions
    searchInput.addEventListener('keydown', function(e) {
        const items = suggestionsContainer.querySelectorAll('.suggestion-item');
        if (!items.length) return;
        
        // Find currently selected item
        const currentSelected = suggestionsContainer.querySelector('.suggestion-item.bg-light');
        let currentIndex = -1;
        
        if (currentSelected) {
            currentIndex = Array.from(items).indexOf(currentSelected);
        }
        
        // Handle up/down arrow keys
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (suggestionsContainer.style.display === 'none') {
                suggestionsContainer.style.display = 'block';
                return;
            }
            
            if (currentIndex < items.length - 1) {
                if (currentSelected) currentSelected.classList.remove('bg-light');
                items[currentIndex + 1].classList.add('bg-light');
                items[currentIndex + 1].scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentIndex > 0) {
                if (currentSelected) currentSelected.classList.remove('bg-light');
                items[currentIndex - 1].classList.add('bg-light');
                items[currentIndex - 1].scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'Enter' && currentSelected) {
            e.preventDefault();
            searchInput.value = currentSelected.textContent;
            suggestionsContainer.style.display = 'none';
            searchInput.form.submit();
        } else if (e.key === 'Escape') {
            suggestionsContainer.style.display = 'none';
        }
    });
});
</script>
</body>
</html>