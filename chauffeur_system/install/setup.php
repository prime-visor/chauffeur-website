<?php
/**
 * One-time setup script - Run once to create database and admin user
 * Access: http://localhost/chauffeur_system/install/setup.php
 * DELETE this file after setup for security!
 */
$host = "localhost";
$user = "root";
$pass = "root";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$sqlFile = __DIR__ . '/../sql/schema.sql';
if (!file_exists($sqlFile)) die('Schema file not found.');
$sql = file_get_contents($sqlFile);
$conn->multi_query($sql);
while ($conn->more_results()) { $conn->next_result(); }

// Update admin password with properly hashed version (use prepared statement)
$conn->select_db('chauffeur_system');
$pwd = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE role = 'admin' LIMIT 1");
$stmt->bind_param("s", $pwd);
$stmt->execute();

echo "<h2>Setup Complete!</h2>";
echo "<p>Database created. Admin: admin@chauffeur.com / admin123</p>";
echo "<p><strong>Delete this install folder for security!</strong></p>";
?>
