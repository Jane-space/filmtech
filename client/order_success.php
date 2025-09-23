<?php
// order_success.php
include '../includes/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use IntaSend\IntaSendPHP\Collection;

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($order_id <= 0) { header("Location: index.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i",$order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) { header("Location: index.php"); exit(); }

$payment_verified = ($order['status'] === 'paid');
$payment_message  = $payment_verified ? "✅ Payment already received!" : "Waiting for payment confirmation...";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-5">
  <div class="card">
    <div class="card-body text-center py-5">
      <h1 class="text-success">Thank You for Your Order!</h1>
      <p>Your order ID: <strong>#<?php echo $order_id; ?></strong></p>
      <p>Email: <strong><?php echo htmlspecialchars($order['email']); ?></strong></p>
      <div id="paymentAlert" class="alert <?php echo $payment_verified?'alert-success':'alert-warning'; ?> mt-3">
        <?php echo $payment_message; ?>
      </div>
      <ul class="list-group mb-3">
        <li class="list-group-item">Name: <?php echo htmlspecialchars($order['first_name'].' '.$order['last_name']); ?></li>
        <li class="list-group-item">Total: KES <?php echo number_format($order['total'],2); ?></li>
        <li class="list-group-item">Payment Method: <?php echo strtoupper($order['payment_method']); ?></li>
        <li class="list-group-item">Status: <strong id="orderStatus"><?php echo strtoupper($order['status']); ?></strong></li>
      </ul>
      <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    </div>
  </div>
</div>

<script>
const orderId = <?php echo $order_id; ?>;
const paymentAlert = document.getElementById('paymentAlert');
const orderStatus = document.getElementById('orderStatus');
<?php if(!$payment_verified): ?>
let polling = setInterval(()=>{
    fetch('check_payment_status.php?id='+orderId)
    .then(r=>r.json())
    .then(data=>{
        if(data.status==='PAID'){
            paymentAlert.classList.remove('alert-warning');
            paymentAlert.classList.add('alert-success');
            paymentAlert.innerHTML='✅ Payment received!';
            orderStatus.innerHTML='PAID';
            clearInterval(polling);
        } else if(data.status){
            paymentAlert.innerHTML='ℹ️ Payment status: '+data.status;
        }
    });
},5000);
<?php endif; ?>
</script>
</body>
</html>
<?php $conn->close(); ?>
