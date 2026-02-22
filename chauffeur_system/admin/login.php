<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (!empty($_SESSION['admin_id'])) {
  header('Location: dashboard.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if (!$email || !$password) {
    $error = 'Please enter email and password.';
  } else {
    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE role = 'admin' AND email = ? AND status = 'active'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['admin_id'] = $user['id'];
      $_SESSION['admin_email'] = $user['email'];
      header('Location: dashboard.php');
      exit;
    } else {
      $error = 'Invalid email or password.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Admin Login | <?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="login-page">
    <div class="login-box">
      <h1>Admin Login</h1>
      <?php if ($error): ?><div class="msg error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
      <form method="POST" action="">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
      </form>
      <p style="margin-top: 1rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
        Default: admin@chauffeur.com / admin123
      </p>
      <p style="margin-top: 0.5rem; text-align: center; font-size: 0.85rem;">
        <a href="reset_password.php">Reset admin password</a> if login fails
      </p>
    </div>
  </div>
</body>
</html>
