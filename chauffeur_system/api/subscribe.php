<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$email = trim($_POST['email'] ?? '');
$name = trim($_POST['name'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO subscribers (email, name) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), status = 'active', subscribed_at = NOW()");
$stmt->bind_param("ss", $email, $name);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
} else {
  echo json_encode(['success' => false, 'message' => 'Could not subscribe. Please try again.']);
}
