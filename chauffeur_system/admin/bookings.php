<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Update status if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
  $id = (int)$_POST['booking_id'];
  $status = $_POST['status'];
  $valid = ['pending','confirmed','in_progress','completed','cancelled'];
  if (in_array($status, $valid)) {
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
  }
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT id, client_name, client_email, client_phone, pickup_location, dropoff_location, service_tier, pickup_time, amount, status, created_at FROM bookings";
if ($filter && in_array($filter, ['pending','confirmed','in_progress','completed','cancelled'])) {
  $sql .= " WHERE status = ?";
  $sql .= " ORDER BY created_at DESC";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $filter);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $sql .= " ORDER BY created_at DESC";
  $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Bookings | Admin | <?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="admin-wrap">
    <nav class="admin-nav">
      <a href="admin/dashboard.php">Dashboard</a>
      <a href="admin/bookings.php">Bookings</a>
      <a href="admin/subscribers.php">Subscribers</a>
      <a href="admin/messages.php">Messages</a>
      <a href="index.php" target="_blank">View Site</a>
      <a href="admin/logout.php" class="logout">Logout</a>
    </nav>

    <div class="admin-content">
      <h1>Manage Bookings</h1>
      <p style="margin-bottom: 1rem;">
        Filter: <a href="admin/bookings.php">All</a> |
        <a href="admin/bookings.php?status=pending">Pending</a> |
        <a href="admin/bookings.php?status=confirmed">Confirmed</a> |
        <a href="admin/bookings.php?status=completed">Completed</a> |
        <a href="admin/bookings.php?status=cancelled">Cancelled</a>
      </p>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Client</th>
              <th>Contact</th>
              <th>Pickup → Drop-off</th>
              <th>Tier</th>
              <th>Date/Time</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td>#<?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['client_name']); ?></td>
              <td><?php echo htmlspecialchars($row['client_email']); ?><br><?php echo htmlspecialchars($row['client_phone']); ?></td>
              <td><?php echo htmlspecialchars(substr($row['pickup_location'], 0, 25)); ?> → <?php echo htmlspecialchars(substr($row['dropoff_location'], 0, 25)); ?></td>
              <td><?php echo ucfirst($row['service_tier']); ?></td>
              <td><?php echo date('M j, g:i A', strtotime($row['pickup_time'])); ?></td>
              <td>$<?php echo number_format($row['amount'], 2); ?></td>
              <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
              <td>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                  <select name="status" onchange="this.form.submit()">
                    <option value="pending" <?php echo $row['status']==='pending'?'selected':''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $row['status']==='confirmed'?'selected':''; ?>>Confirmed</option>
                    <option value="in_progress" <?php echo $row['status']==='in_progress'?'selected':''; ?>>In Progress</option>
                    <option value="completed" <?php echo $row['status']==='completed'?'selected':''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $row['status']==='cancelled'?'selected':''; ?>>Cancelled</option>
                  </select>
                </form>
                <a href="admin/booking_detail.php?id=<?php echo $row['id']; ?>" style="margin-left:0.5rem;">View</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
