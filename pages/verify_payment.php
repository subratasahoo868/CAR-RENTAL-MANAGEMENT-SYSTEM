<?php
require_once __DIR__ . '/../includes/db.php';
requireUserLogin('login.php');
require_once __DIR__ . '/../vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['pending_booking'])) {
    header('Location: user.php?payment=failed');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    unset($_SESSION['pending_booking']);
    header('Location: user.php?payment=failed');
    exit;
}

$key_id     = 'rzp_test_TeyOYQgF7Nougl';
$key_secret = 'duue6KN4ebET3JM6sVvlKzgI';
$api        = new Api($key_id, $key_secret);

$paymentId = $_POST['razorpay_payment_id'] ?? '';
$orderId   = $_POST['razorpay_order_id'] ?? '';
$signature = $_POST['razorpay_signature'] ?? '';
$pending   = $_SESSION['pending_booking'];

if ($paymentId === '' || $orderId === '' || $signature === '' || $orderId !== $pending['razorpay_order_id']) {
    unset($_SESSION['pending_booking']);
    header('Location: user.php?payment=failed');
    exit;
}

try {
    $api->utility->verifyPaymentSignature([
        'razorpay_order_id'   => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature'  => $signature
    ]);

    // Payment verified! Now insert confirmed booking into MySQL
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, car_id, customer_name, contact_number, pickup_date, return_date, message, booking_status, payment_status, paid_amount, razorpay_order_id, razorpay_payment_id) VALUES (?, ?, ?, ?, ?, ?, ?, 'Approved', 'Paid', ?, ?, ?)");
    $stmt->bind_param(
        'iisssssdss',
        $pending['user_id'],
        $pending['car_id'],
        $pending['customer_name'],
        $pending['contact_number'],
        $pending['pickup_date'],
        $pending['return_date'],
        $pending['message'],
        $pending['paid_amount'],
        $orderId,
        $paymentId
    );
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['pending_booking']);
    header('Location: user.php?payment=success');
    exit;
} catch (SignatureVerificationError $e) {
    unset($_SESSION['pending_booking']);
    header('Location: user.php?payment=failed');
    exit;
}