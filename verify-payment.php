<?php
session_start();
include('includes/config.php');

$data = json_decode(file_get_contents("php://input"), true);

$payment_id = $data['payment_id'];
$userId = $_SESSION['user_id'] ?? 0;

if ($payment_id && $userId) {
    // OPTIONAL: Verify with Razorpay API using signature (recommended)
    mysqli_query($con, "UPDATE orders SET paymentMethod='Razorpay', paymentId='$payment_id' WHERE userId='$userId' AND paymentMethod IS NULL");
    unset($_SESSION['cart']);
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
