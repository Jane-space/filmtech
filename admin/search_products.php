<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=filmtech101', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Get search parameters with safety defaults
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$min_price = floatval($_GET['min_price'] ?? 0);
$max_price = floatval($_GET['max_price'] ?? 999999);
$page = intval($_GET['page'] ?? 1);
$limit = intval($_GET['limit'] ?? 20);
$offset = ($page - 1) * $limit;

// Build query safely
$sql = "SELECT * FROM products WHERE is_active = 1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category) && $category !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " AND price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;

// Add sorting
$sort = $_GET['sort'] ?? 'name';
$order = $_GET['order'] ?? 'ASC';
$valid_sorts = ['name', 'price', 'created_at', 'stock_quantity'];
$valid_orders = ['ASC', 'DESC'];

if (in_array($sort, $valid_sorts) && in_array($order, $valid_orders)) {
    $sql .= " ORDER BY $sort $order";
} else {
    $sql .= " ORDER BY name ASC";
}

// Add pagination
$sql .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

// Execute query
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total count for pagination
    $count_sql = "SELECT COUNT(*) as total FROM products WHERE is_active = 1";
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute();
    $total = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo json_encode([
        'success' => true, 
        'products' => $products,
        'total' => $total,
        'page' => $page,
        'total_pages' => ceil($total / $limit)
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Query failed: ' . $e->getMessage()]);
}
?>