<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: bookings.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
  $status = $_POST['status'];
  if (in_array($status, ['pending','confirmed','in_progress','completed','cancelled'])) {
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
  }
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) { header('Location: bookings.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Booking #<?php echo $b['id']; ?> | Admin</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="admin-wrap">
    <nav class="admin-nav">
      <a href="admin/dashboard.php">Dashboard</a>
      <a href="admin/bookings.php">Bookings</a>
      <a href="admin/subscribers.php">Subscribers</a>
      <a href="admin/messages.php">Messages</a>
      <a href="admin/logout.php" class="logout">Logout</a>
    </nav>

    <div class="admin-content">
      <a href="admin/bookings.php">&larr; Back to Bookings</a>
      <h1 style="margin-top: 1rem;">Booking #<?php echo $b['id']; ?></h1>

      <div style="background: var(--bg-card); border: 1px solid var(--border); padding: 2rem; max-width: 600px; margin-top: 2rem; border-radius: 12px;">
  <table style="width: 100%; border-collapse: collapse;">
    <tr>
      <td style="padding: 0.75rem 0; width: 120px; font-weight: 600; color: var(--text-muted);">Client:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo htmlspecialchars($b['client_name']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Email:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo htmlspecialchars($b['client_email']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Phone:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo htmlspecialchars($b['client_phone']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Pickup:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo htmlspecialchars($b['pickup_location']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Drop-off:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo htmlspecialchars($b['dropoff_location']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Service Tier:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo ucfirst($b['service_tier']); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Date & Time:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo date('l, F j, Y \a\t g:i A', strtotime($b['pickup_time'])); ?></td>
    </tr>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Amount:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;">$<?php echo number_format($b['amount'], 2); ?> / hour</td>
    </tr>
    <?php if (!empty($b['special_requests'])): ?>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted); vertical-align: top;">Special Requests:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo nl2br(htmlspecialchars($b['special_requests'])); ?></td>
    </tr>
    <?php endif; ?>
    <tr>
      <td style="padding: 0.75rem 0; font-weight: 600; color: var(--text-muted);">Created:</td>
      <td style="padding: 0.75rem 0; font-weight: 500;"><?php echo date('M j, Y g:i A', strtotime($b['created_at'])); ?></td>
    </tr>
  </table>

  <form method="POST" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
    <table style="width: 100%; border-collapse: collapse;">
      <tr>
        <td style="padding: 0; width: 120px; font-weight: 600; color: var(--text-muted); vertical-align: middle;">Update Status:</td>
        <td style="padding: 0;">
          <select name="status" style="padding: 0.6rem 1rem; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-color); color: var(--text-color); font-size: 0.95rem; width: 200px; cursor: pointer;">
            <option value="pending" <?php echo $b['status']==='pending'?'selected':''; ?>style="color:black;">Pending</option>
            <option value="confirmed" <?php echo $b['status']==='confirmed'?'selected':''; ?>style="color:black;">Confirmed</option>
            <option value="in_progress" <?php echo $b['status']==='in_progress'?'selected':''; ?>style="color:black;">In Progress</option>
            <option value="completed" <?php echo $b['status']==='completed'?'selected':''; ?>style="color:black;">Completed</option>
            <option value="cancelled" <?php echo $b['status']==='cancelled'?'selected':''; ?>style="color:black;">Cancelled</option>
          </select>
        </td>
        <td style="padding: 0; text-align: right;">
          <button type="submit" class="btn btn-primary" style="background: var(--primary); color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">Update</button>
        </td>
      </tr>
    </table>
  </form>
</div>
    </div>
  </div>
</body>
</html>
