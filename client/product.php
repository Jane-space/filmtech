<?php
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
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" class="main-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="col-md-6">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <h4>Ksh<?php echo number_format($product['price'], 2); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <a href="checkout.php?id=<?php echo $product['id']; ?>" class="btn btn-success">Buy Now</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
if ($conn) $conn->close();
?>
