<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . BASE_PATH . '/booking.php');
  exit;
}

$client_name = trim($_POST['client_name'] ?? '');
$client_email = trim($_POST['client_email'] ?? '');
$client_phone = trim($_POST['client_phone'] ?? '');
$pickup_location = trim($_POST['pickup_location'] ?? '');
$dropoff_location = trim($_POST['dropoff_location'] ?? '');
$service_tier = $_POST['service_tier'] ?? '';
$pickup_time = $_POST['pickup_time'] ?? '';
$special_requests = trim($_POST['special_requests'] ?? '');

$valid_tiers = ['economy', 'business', 'executive', 'helicopter'];
if (!$client_name || !$client_email || !$client_phone || !$pickup_location || !$dropoff_location || !in_array($service_tier, $valid_tiers) || !$pickup_time) {
  $_SESSION['booking_error'] = 'Please fill in all required fields.';
  header('Location: ' . BASE_PATH . '/booking.php');
  exit;
}

$amount = PRICES[$service_tier] ?? 50;

$stmt = $conn->prepare("INSERT INTO bookings (client_name, client_email, client_phone, pickup_location, dropoff_location, service_tier, pickup_time, special_requests, amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("ssssssssd", $client_name, $client_email, $client_phone, $pickup_location, $dropoff_location, $service_tier, $pickup_time, $special_requests, $amount);

if ($stmt->execute()) {
  $booking_id = $conn->insert_id;
  header('Location: ' . BASE_PATH . '/booking_confirmation.php?id=' . $booking_id);
  exit;
} else {
  $_SESSION['booking_error'] = 'Could not create booking. Please try again.';
  header('Location: ' . BASE_PATH . '/booking.php');
  exit;
}
