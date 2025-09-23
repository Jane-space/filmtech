<?php
// checkout.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../includes/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use IntaSend\IntaSendPHP\Collection;

// ====================== CONFIG ======================
$publishable_key = 'ISPubKey_live_3874834a-67d7-4064-b116-f0dd84aaa62d'; // your real key
$secret_key      = 'ISSecretKey_live_bd190b12-99d5-431a-8cf1-b7b8118540c2'; // your real key

$mpesaClient = new Collection($publishable_key, $secret_key, "live");

// ====================== CART CHECK ======================
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// ====================== FORM HANDLER ======================
$errors = [];
if (isset($_POST['place_order'])) {
    $required = ['first_name','last_name','email','phone','address','city','zip','country','payment_method'];
    foreach ($required as $f) {
        if (empty($_POST[$f])) {
            $errors[$f] = "This field is required";
        }
    }

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if ($_POST['payment_method'] === 'mpesa') {
        $phone_number = trim($_POST['phone']);
        if (!preg_match('/^2547[0-9]{8}$/', $phone_number)) {
            $errors['phone'] = "Invalid M-Pesa phone. Use format 2547XXXXXXXX";
        }
    }

    if (empty($errors)) {
        // Calculate total
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $grand_total = $total + 10; // shipping fee

        // Save order
        $query = "INSERT INTO orders (first_name,last_name,email,phone,address,city,zip,country,payment_method,total,status)
                  VALUES (?,?,?,?,?,?,?,?,?,?,'waiting_for_payment')";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssssssd",
            $_POST['first_name'], $_POST['last_name'], $_POST['email'],
            $_POST['phone'], $_POST['address'], $_POST['city'],
            $_POST['zip'], $_POST['country'], $_POST['payment_method'],
            $grand_total
        );

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;

            // Save order items
            foreach ($_SESSION['cart'] as $item) {
                $item_query = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                               VALUES (?, ?, ?, ?, ?)";
                $item_stmt = $conn->prepare($item_query);
                $item_stmt->bind_param("iisid", 
                    $order_id, $item['id'], $item['name'], $item['quantity'], $item['price']
                );
                $item_stmt->execute();
            }

            // IntaSend payment init
            try {
                $api_ref = "ORDER-" . $order_id;
                if ($_POST['payment_method'] === 'mpesa') {
                    // Trigger M-Pesa STK Push
                    $mpesaClient->create([
                        "amount"       => $grand_total,
                        "currency"     => "KES",
                        "payment_method"=> "mpesa",
                        "phone"        => $_POST['phone'],
                        "email"        => $_POST['email'],
                        "first_name"   => $_POST['first_name'],
                        "last_name"    => $_POST['last_name'],
                        "api_ref"      => $api_ref,
                        "callback_url" => "https://yourdomain.com/callback.php"
                    ]);
                } else {
                    $mpesaClient->create([
                        "amount"   => $grand_total,
                        "currency" => "KES",
                        "api_ref"  => $api_ref,
                    ]);
                }
            } catch (Exception $e) {
                // log error but still redirect
                error_log("Payment init error: " . $e->getMessage());
            }

            // clear cart + redirect
            $_SESSION['cart'] = [];
            header("Location: order_success.php?id=$order_id&status=waiting");
            exit();
        } else {
            $errors['database'] = "Error saving order: " . $conn->error;
        }
    }
}

// ====================== CART TOTAL ======================
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$grand_total = $total + 10;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FilmTech - Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h1>Checkout</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $err) echo "<div>$err</div>"; ?>
    </div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-8">
      <form method="POST">
        <div class="row">
          <div class="col-md-6 mb-3"><label>First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Phone (M-Pesa: 2547XXXXXXXX)</label><input type="text" name="phone" class="form-control" required></div>
        <div class="mb-3"><label>Address</label><input type="text" name="address" class="form-control" required></div>
        <div class="row">
          <div class="col-md-6 mb-3"><label>City</label><input type="text" name="city" class="form-control" required></div>
          <div class="col-md-6 mb-3"><label>ZIP</label><input type="text" name="zip" class="form-control" required></div>
        </div>
        <div class="mb-3"><label>Country</label><input type="text" name="country" class="form-control" value="Kenya" required></div>
        <div class="mb-3">
          <label>Payment Method</label>
          <select name="payment_method" id="payment_method" class="form-control" required>
            <option value="">-- Select Payment Method --</option>
            <option value="mpesa">M-Pesa</option>
            <option value="credit_card">Credit/Debit Card</option>
            <option value="paypal">PayPal</option>
          </select>
        </div>
        <div id="payment_instructions" class="alert alert-info" style="display:none;"></div>
        <button type="submit" name="place_order" class="btn btn-primary mt-3">Place Order</button>
      </form>
    </div>

    <div class="col-md-4">
      <h4>Order Summary</h4>
      <ul class="list-group mb-3">
        <?php foreach ($_SESSION['cart'] as $item): ?>
          <li class="list-group-item d-flex justify-content-between">
            <?= htmlspecialchars($item['name']) ?> (x<?= $item['quantity'] ?>)
            <span>KES <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
          </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between"><strong>Shipping</strong><span>KES 10.00</span></li>
        <li class="list-group-item d-flex justify-content-between"><strong>Total</strong><span>KES <?= number_format($grand_total, 2) ?></span></li>
      </ul>
    </div>
  </div>
</div>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
  var instructions = document.getElementById('payment_instructions');
  instructions.style.display = 'block';
  switch (this.value) {
    case 'mpesa': instructions.innerHTML = "📱 You will receive an M-Pesa STK push on your phone. Enter your PIN to complete payment."; break;
    case 'credit_card': instructions.innerHTML = "💳 You will be redirected to securely pay with your Visa/MasterCard."; break;
    case 'paypal': instructions.innerHTML = "🌍 You will be redirected to PayPal to complete your payment."; break;
    default: instructions.style.display = 'none';
  }
});
</script>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
