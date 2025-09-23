<?php
// check_payment_status.php - Returns payment status as JSON
include '../includes/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use IntaSend\IntaSendPHP\Collection;

header('Content-Type: application/json');

// ====================== CONFIGURE YOUR KEYS ======================
$publishable_key = 'ISPubKey_live_3874834a-67d7-4064-b116-f0dd84aaa62d'; // your real key
$secret_key      = 'ISSecretKey_live_bd190b12-99d5-431a-8cf1-b7b8118540c2'; // your real key

$collectionClient = new Collection($publishable_key, $secret_key, "live");

// ====================== GET ORDER ID ======================
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    echo json_encode(['status' => 'INVALID']);
    exit();
}

// Fetch order from DB
$query = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo json_encode(['status' => 'NOT_FOUND']);
    exit();
}

// ====================== CHECK PAYMENT ======================
$api_ref = "ORDER-" . $order_id;

try {
    $response = $collectionClient->status($api_ref);
    $status = isset($response['invoice']['state']) ? $response['invoice']['state'] : 'UNKNOWN';

    // Update DB and send email if payment confirmed
    if ($status === 'PAID' && $order['status'] !== 'paid') {
        // Update DB
        $update = $conn->prepare("UPDATE orders SET status='paid' WHERE id=?");
        $update->bind_param("i", $order_id);
        $update->execute();

        // ------------------- SEND EMAIL -------------------
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration (example using Gmail SMTP)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your_email@gmail.com';   // your SMTP email
            $mail->Password   = 'your_email_password';    // SMTP password or app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@filmtech.com', 'FilmTech');
            $mail->addAddress($order['email'], $order['first_name'] . ' ' . $order['last_name']);

            $mail->isHTML(false);
            $mail->Subject = "Payment Confirmation - FilmTech Order #$order_id";
            $mail->Body    = "Hi " . $order['first_name'] . ",\n\n" .
                             "Your payment for order #$order_id has been received successfully!\n\n" .
                             "Thank you for shopping with us.\n\nFilmTech Team";

            $mail->send();
        } catch (Exception $e) {
            // Optionally log email error for debugging
            error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    }

    echo json_encode(['status' => $status]);
} catch (Exception $e) {
    echo json_encode(['status' => 'ERROR', 'message' => $e->getMessage()]);
}

$conn->close();
?>