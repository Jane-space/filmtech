<?php
session_start();
include '../includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Product not found!";
    exit;
}

$product_id = intval($_GET['id']); 

// Fetch product details
$product = null;
if ($conn) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
} else {
    error_log("Database connection failed in product.php");
}

if (!$product) {
    echo "Product not found!";
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - FilmTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }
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
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" class="main-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
            
            </div>
            
            <div class="col-md-6" style= "">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <h4>Ksh<?php echo number_format($product['price'], 2); ?></h4>
                <br>
                 <!-- ✅ Add to Cart + Buy Now -->
                <form method="post" action="cart.php" class="mb-3">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo $product['image_path']; ?>">
                    <div class="input-group mb-3" style="max-width:200px;">
                        <input type="number" name="quantity" value="1" min="1" class="form-control">
                        <button type="submit" name="add_to_cart" class="btn btn-success">Add to Cart</button>
                    </div>
                </form>

                <a href="checkout.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Buy Now</a>

                
            </div>
            
                <h2>Product details</h2>
                
                <p style="font-size: 20px;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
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
</body>
</html>
