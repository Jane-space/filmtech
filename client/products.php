<?php
// client/products.php
session_start();
include '../includes/config.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Fetch products with error handling
$featured_products = [];
$current_title = "All Products";

if ($conn) {
     // Build dynamic query with filters
    $conditions = [];

    if (isset($_GET['category_name']) && !empty($_GET['category_name'])) {
        $category = $conn->real_escape_string($_GET['category_name']);
        $conditions[] = "category_name = '$category'";
        $current_title = $category . " Products";
    }

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $conn->real_escape_string($_GET['search']);
        $conditions[] = "(name LIKE '%$search%' OR category_name LIKE '%$search%')";
        $current_title = "Search results for: " . htmlspecialchars($_GET['search']);
    }

    $featured_query = "SELECT * FROM products";
    if (!empty($conditions)) {
        $featured_query .= " WHERE " . implode(" AND ", $conditions);
    }

    $featured_result = $conn->query($featured_query);
    if ($featured_result) {
        while ($product = $featured_result->fetch_assoc()) {
            $featured_products[] = $product;
        }
    }
} else {
    error_log("Database connection failed in products.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilmTech - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0066cc;
            --primary-dark: #0052a3;
            --primary-light: #4d94ff;
            --secondary: #333333;
            --accent: #00a8ff;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --text-dark: #333333;
            --text-light: #666666;
            --border: #e0e0e0;
        }

        body { 
            background: var(--light-bg); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Header Styles */
        .top-banner {
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
            text-align: center;
            padding: 10px 0;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .header-main {
            background: var(--white);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-bottom: 3px solid var(--primary);
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            line-height: 1.2;
        }

        .brand-logo span:first-child {
            font-size: 28px;
            font-weight: 800;
        }

        .brand-logo span:last-child {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 1.5px;
        }

        .search-container {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        .search-input {
            border-radius: 30px;
            padding: 12px 20px;
            border: 2px solid var(--border);
            width: 100%;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
        }

        .search-button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary);
            border: none;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            color: white;
            transition: all 0.3s;
        }

        .search-button:hover {
            background: var(--primary-dark);
        }

        .header-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 25px;
        }

        .header-action-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-dark);
            font-size: 13px;
            transition: color 0.3s;
        }

        .header-action-item:hover {
            color: var(--primary);
        }

        .header-action-item i {
            font-size: 20px;
            margin-bottom: 3px;
        }

        .cart-count {
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        /* WhatsApp Floating Button */
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 40px;
    right: 40px;
    background-color: #25d366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.whatsapp-float:hover {
    background-color: #128C7E;
    transform: scale(1.1);
}


        /* Navigation */
        .main-nav {
            background: var(--primary-dark);
            padding: 0;
        }

        .nav-link {
            color: white !important;
            padding: 15px 20px !important;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 3px solid var(--accent);
        }

        /* Product Cards */
        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
            color: var(--primary-dark);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent);
        }

        .product-container {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            height: 100%;
        }

        .product-container:hover {
            transform: scale(1.05); /* Zoom 5% */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .placeholder-image {
            height: 200px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-weight: bold;
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .card-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Footer */
        .footer {
            background: var(--secondary);
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
        }

        .footer h5 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .footer a {
            color: #cccccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #444;
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #aaaaaa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-actions {
                justify-content: center;
                margin-top: 15px;
            }
            
            .brand-logo {
                font-size: 24px;
            }
            
            .brand-logo span:first-child {
                font-size: 22px;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .product-container:hover {
                transform: scale(1.02); /* Slightly reduced zoom on mobile */
            }
            
            .card-img-top {
                height: 180px;
            }
        }

        @media (max-width: 576px) {
            .header-actions {
                gap: 15px;
            }
            
            .header-action-item {
                font-size: 12px;
            }
            
            .header-action-item i {
                font-size: 18px;
            }
            
            .brand-logo {
                font-size: 20px;
            }
            
            .brand-logo span:first-child {
                font-size: 18px;
            }
            
            .brand-logo span:last-child {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Banner -->
    <div class="top-banner">
        YOU ONE STOP SHOP FOR PROFESSIONAL IT SOLUTIONS
    </div>

    <!-- Main Header -->
    <header class="header-main">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="brand-container">
                        <a href="../index.php" class="brand-logo">
                            <span>FILM TECH</span>
                            <span>ENTERPRISES</span>
                        </a>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="search-container">
                        <input type="text" class="search-input" placeholder="Search laptops, desktops, accessories...">
                        <button class="search-button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="header-actions">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="customer_dashboard.php" class="header-action-item position-relative">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="header-action-item position-relative">
                                <i class="far fa-user"></i>
                                <span>Login</span>
                            </a>
                        <?php endif; ?>
                        <a href="about.php" class="header-action-item">
                            <i class="far fa-question-circle"></i>
                            <span>Support</span>
                        </a>
                       <a href="../client/cart.php" class="header-action-item position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
                        <span class="cart-count position-absolute"><?php echo count($_SESSION['cart']); ?></span>
                    </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark main-nav">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="products.php">All Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=Laptops">Laptops</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=Desktops">Desktops</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=Accessories">Accessories</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=POS">POS Systems</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=Printers">Printers</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <h2 class="section-title text-center">All Products</h2>
        <div class="row">
            <?php if (!empty($featured_products)): ?>
                <?php foreach($featured_products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="product-container">
                            <div class="card h-100">
                                <?php if (!empty($product['image_path'])): ?>
                                    <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-image">No Image</div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text">Ksh <?php echo number_format($product['price'], 2); ?></p>
                                    <p class="text-muted mb-3"><?php echo htmlspecialchars($product['category_name']); ?></p>
                                    <div class="mt-auto">
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No products available at the moment.</p>
                    <a href="login.php" class="btn btn-primary me-2">Login/Sign Up</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- WhatsApp Floating Button -->
<a href="https://wa.me/254745498167?text=Hi%20FilmTech%20Enterprises%2C%20I%20have%20a%20question%20about%20your%20products" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>FilmTech Enterprises</h5>
                    <p>Your premier destination for professional IT equipment tailored for creative professionals. We provide high-performance laptops, desktops, and accessories for filmmakers, designers, and content creators.</p>
                </div>
                <div class="col-md-2">
                    <h5>Products</h5>
                    <ul class="list-unstyled">
                        <li><a href="products.php">All Products</a></li>
                        <li><a href="products.php?category=Laptops">Laptops</a></li>
                        <li><a href="products.php?category=Desktops">Desktops</a></li>
                        <li><a href="products.php?category=Accessories">Accessories</a></li>
                        <li><a href="products.php?category=POS">POS Systems</a></li>
                        <li><a href="products.php?category=Printers">Printers</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Customer Service</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php">Help Center</a></li>
                        <li><a href="about.php">Warranty & Support</a></li>
                        <li><a href="about.php">Shipping Info</a></li>
                        <li><a href="about.php">Returns Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled contact-info">
                        <li><i class="fas fa-phone"></i> +254 700 123 456</li>
                        <li><i class="fas fa-envelope"></i> sales@filmtechenterprises.co.ke</li>
                        <li><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 8:00 AM - 6:00 PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 FilmTech Enterprises. All rights reserved. | Professional IT Solutions for Creatives</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const searchButton = document.querySelector('.search-button');
            
            searchButton.addEventListener('click', function() {
                if (searchInput.value.trim() !== '') {
                    window.location.href = `products.php?search=${encodeURIComponent(searchInput.value)}`;
                }
            });
            
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && searchInput.value.trim() !== '') {
                    window.location.href = `products.php?search=${encodeURIComponent(searchInput.value)}`;
                }
            });
        });
    </script>
</body>
</html>

<?php 
if ($conn) {
    $conn->close();
}
?>