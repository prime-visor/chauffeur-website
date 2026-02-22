<?php
/**
 * One-time script to fix admin password.
 * Run: http://localhost/chauffeur_system/admin/reset_password.php
 * DELETE this file after use for security!
 */
require_once __DIR__ . '/../includes/db.php';

$newPassword = 'admin123';
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

// Update existing admin or insert if none exists
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE role = 'admin' LIMIT 1");
$stmt->bind_param("s", $hash);
$stmt->execute();

if ($conn->affected_rows > 0) {
  echo "<h2>Password reset successful!</h2>";
  echo "<p>Admin login: admin@chauffeur.com / admin123</p>";
  echo "<p><a href='login.php'>Go to login</a></p>";
} else {
  // No admin found - insert one
  $name = 'Administrator';
  $email = 'admin@chauffeur.com';
  $phone = '+1234567890';
  $role = 'admin';
  $status = 'active';
  $stmt = $conn->prepare("INSERT INTO users (name, email, phone, role, password, status) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssss", $name, $email, $phone, $role, $hash, $status);
  if ($stmt->execute()) {
    echo "<h2>Admin user created!</h2>";
    echo "<p>Login: admin@chauffeur.com / admin123</p>";
    echo "<p><a href='login.php'>Go to login</a></p>";
  } else {
    echo "<h2>Error</h2><p>Could not create admin. " . htmlspecialchars($conn->error) . "</p>";
  }
}
echo "<p style='color:#ef4444;'><strong>Delete this file (reset_password.php) after use!</strong></p>";
?>
