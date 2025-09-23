<?php
// mpesa_callback.php
include '../includes/config.php';
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

// Get raw POST data from IntaSend
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (!isset($data['api_ref']) || !isset($data['status'])) {
    echo json_encode(['error' => 'INVALID']);
    exit();
}

$api_ref = $data['api_ref'];   // e.g. ORDER-123
$status  = $data['status'];    // e.g. PAID

// Extract order_id from api_ref
if (!preg_match('/ORDER-(\d+)/', $api_ref, $matches)) {
    echo json_encode(['error' => 'INVALID_REF']);
    exit();
}
$order_id = intval($matches[1]);

// Fetch order from DB
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    echo json_encode(['error' => 'NOT_FOUND']);
    exit();
}

// Update order if payment confirmed
if ($status === 'PAID' && $order['status'] !== 'paid') {
    $update = $conn->prepare("UPDATE orders SET status='paid' WHERE id=?");
    $update->bind_param("i", $order_id);
    $update->execute();

    // Send confirmation email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@gmail.com';
        $mail->Password = 'your_email_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('no-reply@filmtech.com', 'FilmTech');
        $mail->addAddress($order['email'], $order['first_name'].' '.$order['last_name']);
        $mail->isHTML(false);
        $mail->Subject = "Payment Confirmation - Order #$order_id";
        $mail->Body = "Hi {$order['first_name']},\n\nYour payment for order #$order_id has been received successfully!\n\nThank you!\nFilmTech Team";

        $mail->send();
    } catch(Exception $e){
        error_log("Email error: ".$mail->ErrorInfo);
    }
}

echo json_encode(['status' => $status]);
$conn->close();
?>
