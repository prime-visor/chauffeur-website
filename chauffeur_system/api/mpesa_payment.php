<?php
$booking_id = $_POST['booking_id'];
$phone = $_POST['phone'];
$amount = $_POST['amount'];
$mpesa_code = "MPESA123456";
include '../includes/db.php';
$stmt = $conn->prepare("INSERT INTO payments (booking_id, method, amount, mpesa_code, status) VALUES (?, 'mpesa', ?, ?, 'paid')");
$stmt->bind_param("ids", $booking_id, $amount, $mpesa_code);
$stmt->execute();
echo "✅ Payment recorded successfully.";
?>