<?php
session_start();
require_once 'includes/config.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Check if 'featured' column exists
$check_column = $conn->query("SHOW COLUMNS FROM products LIKE 'featured'");
$featured_column_exists = ($check_column->num_rows > 0);

// Fetch categories for filter dropdown
$categories = [];
$cat_result = $conn->query("SELECT DISTINCT category_name FROM products");
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) $categories[] = $row['category_name'];
}

// Base query
$sql = "SELECT * FROM products WHERE 1=1";

// Handle search
if (!empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}

// Handle price filter
if (!empty($_GET['price_filter'])) {
    $price_filter = $_GET['price_filter'];
    if ($price_filter == '0-1000') $sql .= " AND price BETWEEN 0 AND 1000";
    elseif ($price_filter == '1000-5000') $sql .= " AND price BETWEEN 1001 AND 5000";
    elseif ($price_filter == '5000-10000') $sql .= " AND price BETWEEN 5001 AND 10000";
    elseif ($price_filter == '10000+') $sql .= " AND price > 10000";
}

// Handle category filter
if (!empty($_GET['category'])) {
    $category = $conn->real_escape_string($_GET['category']);
    $sql .= " AND category='$category'";
}

// Optional: limit to featured products
if ($featured_column_exists) $sql .= " AND featured = 1 LIMIT 6";

// Execute query
$featured_result = $conn->query($sql);
$featured_products = [];
if ($featured_result) {
    while ($product = $featured_result->fetch_assoc()) $featured_products[] = $product;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FilmTech Enterprises - Professional IT Solutions</title>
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

/* Carousel Section */
.carousel-section {
    margin: 20px 0;
}

.carousel-item img {
    height: 450px;
    object-fit: cover;
    width: 100%;
}

.carousel-caption {
    background: rgba(0, 0, 0, 0.7);
    border-radius: 10px;
    padding: 20px;
    bottom: 30px;
    left: 10%;
    right: 10%;
}

.carousel-caption h3 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 10px;
    color: var(--accent);
}

.carousel-caption p {
    font-size: 18px;
}

/* Promotional Banner */
.promo-banner {
    background: linear-gradient(to right, var(--primary), var(--accent));
    color: white;
    padding: 50px 0;
    text-align: center;
    margin: 30px 0;
    border-radius: 10px;
}

.promo-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 15px;
}

.promo-subtitle {
    font-size: 20px;
    margin-bottom: 25px;
    opacity: 0.9;
}

.discover-btn {
    background: white;
    color: var(--primary);
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s;
    font-size: 16px;
}

.discover-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Flash Sales Section */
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

.flash-sales {
    background: var(--white);
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-top: 4px solid var(--primary);
}

.product-card {
    background: var(--white);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    border: 1px solid var(--border);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    border-color: var(--primary-light);
}

.product-image {
    height: 200px;
    width: 100%;
    object-fit: cover;
}

.product-info {
    padding: 20px;
}

.product-title {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 8px;
    height: 45px;
    overflow: hidden;
    color: var(--text-dark);
}

.product-price {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary);
}

.original-price {
    font-size: 15px;
    color: var(--text-light);
    text-decoration: line-through;
    margin-left: 8px;
}

.discount-badge {
    background: #ff4444;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    position: absolute;
    top: 15px;
    left: 15px;
}

.whatsapp-order {
    background: #25D366;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 15px;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
    width: 100%;
    justify-content: center;
    transition: all 0.3s;
}

.whatsapp-order:hover {
    background: #128C7E;
    transform: translateY(-2px);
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

/* Promotional Sections */
.promo-section {
    padding: 50px 0;
    text-align: center;
}

.about-filmtech {
    background: linear-gradient(to right, var(--primary-dark), var(--primary));
    color: white;
}

.promo-section h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
}

.promo-section p {
    font-size: 18px;
    margin-bottom: 25px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

/* Filter Section */
.filter-section {
    background: var(--white);
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 30px;
    border-left: 4px solid var(--primary);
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

.contact-info li {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Category Badges */
.category-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0;
}

.category-badge {
    background: var(--primary-light);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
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
    
    .promo-title {
        font-size: 28px;
    }
    
    .promo-subtitle {
        font-size: 16px;
    }
    
    .whatsapp-float {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 24px;
    }
    
    .carousel-item img {
        height: 250px;
    }
    
    .carousel-caption {
        bottom: 10px;
        left: 5%;
        right: 5%;
        padding: 10px;
    }
    
    .carousel-caption h3 {
        font-size: 18px;
    }
    
    .carousel-caption p {
        font-size: 14px;
    }
    
}
.card-img-top {
            height: 200px;
            object-fit: cover;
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

        /* Hover magnify effect */
        .product-container {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .product-container:hover {
            transform: scale(1.05); /* Zoom 5% */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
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
                    <a href="index.php" class="brand-logo">
                        <span>FILM TECH</span>
                        <span>ENTERPRISES</span>
                    </a>
                </div>
            </div>
            <div class="col-md-5">
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Search laptops, desktops, accessories..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="search-button"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="header-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="client/customer_dashboard.php" class="header-action-item position-relative">
                            <i class="far fa-user"></i>
                            <span>Dashboard</span>
                        </a>
                    <?php else: ?>
                        <a href="client/login.php" class="header-action-item position-relative">
                            <i class="far fa-user"></i>
                            <span>Login</span>
                        </a>
                    <?php endif; ?>
                    <a href="client/about.php" class="header-action-item">
                        <i class="far fa-question-circle"></i>
                        <span>Support</span>
                    </a>
                    <a href="client/cart.php" class="header-action-item position-relative">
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
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php">All Products</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php?category=Laptops">Laptops</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php?category=Desktops">Desktops</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php?category=Accessories">Accessories</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php?category=POS">POS Systems</a></li>
                <li class="nav-item"><a class="nav-link" href="client/products.php?category=Printers">Printers</a></li>
                <li class="nav-item"><a class="nav-link" href="client/about.php">About Us</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="client/login.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="client/signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Carousel Section -->
<section class="carousel-section">
    <div class="container-fluid px-0">
        <div id="laptopCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#laptopCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#laptopCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#laptopCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Professional Laptops">
                    <div class="carousel-caption">
                        <h3>Professional Laptops for Creatives</h3>
                        <p>High-performance laptops optimized for video editing, graphic design, and content creation</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Desktop Workstations">
                    <div class="carousel-caption">
                        <h3>Powerful Desktop Workstations</h3>
                        <p>Custom-built desktops with cutting-edge components for demanding creative workflows</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Accessories">
                    <div class="carousel-caption">
                        <h3>Professional Accessories & Equipment</h3>
                        <p>Everything you need to complete your creative workspace</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#laptopCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#laptopCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- Category Badges -->
<section class="container mt-4">
    <div class="category-badges justify-content-center">
        <a href="client/products.php?category=Laptops" class="category-badge text-decoration-none">Laptops</a>
        <a href="client/products.php?category=Desktops" class="category-badge text-decoration-none">Desktops</a>
        <a href="client/products.php?category=Monitors" class="category-badge text-decoration-none">Monitors</a>
        <a href="client/products.php?category=Printers" class="category-badge text-decoration-none">Printers</a>
        <a href="client/products.php?category=POS" class="category-badge text-decoration-none">POS Systems</a>
        <a href="client/products.php?category=Accessories" class="category-badge text-decoration-none">Accessories</a>
        <a href="client/products.php?category=Networking" class="category-badge text-decoration-none">Networking</a>
        <a href="client/products.php?category=Storage" class="category-badge text-decoration-none">Storage</a>
    </div>
</section>

<!-- Promotional Banner -->
<section class="promo-banner">
    <div class="container">
        <h1 class="promo-title">0% INTEREST FINANCING AVAILABLE</h1>
        <p class="promo-subtitle">Get the professional equipment you need with flexible payment options</p>
        <a href="client/about.php" class="discover-btn text-decoration-none">LEARN MORE</a>
    </div>
</section>

<!-- Flash Sales Section -->
<section class="container">
    <div class="flash-sales">
        <h2 class="section-title">Featured Products</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="product-card position-relative">
                    <span class="discount-badge">-15%</span>
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="product-image" alt="HP Elitebook 840">
                    <div class="product-info">
                        <h5 class="product-title">HP Elitebook 840 - Core i7, 16GB RAM, 512GB SSD</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="product-price">KSHS 89,999</span>
                                <span class="original-price">105,999</span>
                            </div>
                        </div>
                        <p class="text-muted mb-2">Ideal for video editing and graphic design</p>
                        <a href="client/product.php?id=30" class="btn btn-primary w-100" style="background: var(--primary); border-color: var(--primary);">View Details</a>
                        <button class="whatsapp-order mt-2" onclick="openWhatsApp('HP Elitebook 840 - Core i7, 16GB RAM, 512GB SSD', 89999)">
                            <i class="fab fa-whatsapp"></i> Inquire Now
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="product-card position-relative">
                    <span class="discount-badge">-10%</span>
                    <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="product-image" alt="Dell Precision Workstation">
                    <div class="product-info">
                        <h5 class="product-title">Dell Precision Workstation - Xeon CPU, 32GB RAM</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="product-price">KSHS 245,999</span>
                                <span class="original-price">272,999</span>
                            </div>
                        </div>
                        <p class="text-muted mb-2">Professional desktop for heavy rendering tasks</p>
                        <a href="client/product.php?id=2" class="btn btn-primary w-100" style="background: var(--primary); border-color: var(--primary);">View Details</a>
                        <button class="whatsapp-order mt-2" onclick="openWhatsApp('Dell Precision Workstation - Xeon CPU, 32GB RAM', 245999)">
                            <i class="fab fa-whatsapp"></i> Inquire Now
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="product-card position-relative">
                    <span class="discount-badge">-20%</span>
                    <img src="https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="product-image" alt="Epson POS System">
                    <div class="product-info">
                        <h5 class="product-title">Epson POS System with Touchscreen & Cash Drawer</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="product-price">KSHS 45,999</span>
                                <span class="original-price">57,499</span>
                            </div>
                        </div>
                        <p class="text-muted mb-2">Complete retail solution for your business</p>
                        <a href="client/product.php?id=3" class="btn btn-primary w-100" style="background: var(--primary); border-color: var(--primary);">View Details</a>
                        <button class="whatsapp-order mt-2" onclick="openWhatsApp('Epson POS System with Touchscreen & Cash Drawer', 45999)">
                            <i class="fab fa-whatsapp"></i> Inquire Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About FilmTech Section -->
<section class="promo-section about-filmtech">
    <div class="container">
        <h2>ABOUT FILMTECH ENTERPRISES</h2>
        <p>For over a decade, FilmTech Enterprises has been the trusted provider of professional IT equipment. We specialize in high-performance laptops, desktops, and accessories tailored for your liking, graphic designers,offices,homes and content creators.</p>
        <a href="client/about.php" class="discover-btn text-decoration-none" style="color: var(--primary);">OUR STORY</a>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="container filter-section">
    <form method="get" action="client/products.php" class="row g-3 align-items-center">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        </div>
        <div class="col-md-3">
            <select name="price_filter" class="form-select">
                <option value="">Filter by Price</option>
                <option value="0-1000" <?php if(isset($_GET['price_filter']) && $_GET['price_filter']=='0-1000') echo 'selected'; ?>>Ksh 0 - 1,000</option>
                <option value="1000-5000" <?php if(isset($_GET['price_filter']) && $_GET['price_filter']=='1000-5000') echo 'selected'; ?>>Ksh 1,001 - 5,000</option>
                <option value="5000-10000" <?php if(isset($_GET['price_filter']) && $_GET['price_filter']=='5000-10000') echo 'selected'; ?>>Ksh 5,001 - 10,000</option>
                <option value="10000+" <?php if(isset($_GET['price_filter']) && $_GET['price_filter']=='10000+') echo 'selected'; ?>>Above Ksh 10,000</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php if(isset($_GET['category']) && $_GET['category']==$cat) echo 'selected'; ?>><?php echo htmlspecialchars($cat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100" style="background: var(--primary); border-color: var(--primary);">Apply</button>
        </div>
    </form>
</section>

<!-- Featured Products Grid -->
<section class="container py-5">
    <h2 class="section-title"><?php echo $featured_column_exists ? 'Featured Products' : 'Our Products'; ?></h2>
    <div class="row g-4">
    <?php if (!empty($featured_products)): ?>
        <?php foreach($featured_products as $product): ?>
        <div class="col-md-4">
            <div class="product-card">
                <?php if (!empty($product['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div class="placeholder-image">No Image</div>
                <?php endif; ?>
                <div class="product-info">
                    <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="product-price">Ksh <?php echo number_format($product['price'], 2); ?></p>
                    <p class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?></p>
                    <a href="client/product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100" style="background: var(--primary); border-color: var(--primary);">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
    <div class="col-12 text-center"><p class="text-muted">No products found.</p></div>
    <?php endif; ?>
    </div>
    <div class="text-center mt-4">
        <a href="client/products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
    </div>
</section>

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
                    <li><a href="client/products.php">All Products</a></li>
                    <li><a href="client/products.php?category=Laptops">Laptops</a></li>
                    <li><a href="client/products.php?category=Desktops">Desktops</a></li>
                    <li><a href="client/products.php?category=Accessories">Accessories</a></li>
                    <li><a href="client/products.php?category=POS">POS Systems</a></li>
                    <li><a href="client/products.php?category=Printers">Printers</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Customer Service</h5>
                <ul class="list-unstyled">
                    <li><a href="client/about.php">Help Center</a></li>
                    <li><a href="client/about.php">Warranty & Support</a></li>
                    <li><a href="client/about.php">Shipping Info</a></li>
                    <li><a href="client/about.php">Returns Policy</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact Us</h5>
                <ul class="list-unstyled contact-info">
                    <li><i class="fas fa-phone"></i> +254 745498167</li>
                    <li><i class="fas fa-envelope"></i> sales@filmtechenterprises.co.ke</li>
                    <li><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</li>
                    <li><i class="fas fa-clock"></i> Mon-Fri: 8:00 AM - 6:00