<?php
include '../includes/config.php';

// Check if 'featured' column exists
$check_column = $conn->query("SHOW COLUMNS FROM products LIKE 'featured'");
$featured_column_exists = ($check_column->num_rows > 0);

// Fetch categories for filter dropdown
$categories = [];
$cat_result = $conn->query("SELECT DISTINCT category FROM products");
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) $categories[] = $row['category'];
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
$products_result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FilmTech - Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; font-family: Arial, sans-serif; }

/* Carousel styling */
.carousel-inner { display: flex; justify-content: center; align-items: center; }
.carousel-inner img { max-height: 300px; width: auto; object-fit: contain; }

/* Product styling */
.product-container { transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer; background: #fff; border-radius: 10px; }
.product-container:hover { transform: scale(1.05); box-shadow: 0 15px 35px rgba(0,0,0,0.25); }
.card-img-top { height: 200px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px; }
.placeholder-image { height: 200px; display:flex; align-items:center; justify-content:center; background:#e9ecef; color:#6c757d; font-weight:bold; border-top-left-radius:10px; border-top-right-radius:10px; }

/* Filter section */
.filter-section { background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); margin-bottom:30px; }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- Carousel Section -->
<section class="py-4">
<div class="container">
<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner text-center">
    <div class="carousel-item active">
      <img src="uploads/slide1.jpg" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block">
        <h5>Professional Cameras</h5>
        <p>High-quality cameras for filmmakers</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="uploads/slide2.jpg" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block">
        <h5>Lenses & Accessories</h5>
        <p>Top-notch lenses and accessories</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="uploads/slide3.jpg" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block">
        <h5>Lighting Equipment</h5>
        <p>Illuminate your film projects professionally</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>
</section>

<!-- Search & Filter Section -->
<section class="container filter-section">
<form method="get" class="row g-3 align-items-center">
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
        <button type="submit" class="btn btn-primary w-100">Apply</button>
    </div>
</form>
</section>

<!-- Products Grid -->
<section class="py-5">
<div class="container">
<h2 class="text-center mb-5"><?php echo $featured_column_exists ? 'Featured Products' : 'Our Products'; ?></h2>
<div class="row g-4">
<?php if ($products_result->num_rows > 0): ?>
    <?php while($product = $products_result->fetch_assoc()): ?>
    <div class="col-md-4">
        <div class="product-container card h-100">
            <?php if (!empty($product['image_path'])): ?>
                <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php else: ?>
                <div class="placeholder-image">No Image</div>
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                <p class="card-text">Ksh <?php echo number_format($product['price'], 2); ?></p>
                <p class="text-muted"><?php echo htmlspecialchars($product['category']); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
<div class="col-12 text-center"><p class="text-muted">No products found.</p></div>
<?php endif; ?>
</div>
</div>
</section>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
