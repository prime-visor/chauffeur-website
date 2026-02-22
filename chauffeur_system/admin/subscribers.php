<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="subscribers_' . date('Y-m-d') . '.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['ID', 'Email', 'Name', 'Subscribed At', 'Status']);
  $res = $conn->query("SELECT id, email, name, subscribed_at, status FROM subscribers ORDER BY subscribed_at DESC");
  while ($row = $res->fetch_assoc()) fputcsv($out, $row);
  fclose($out);
  exit;
}

$result = $conn->query("SELECT id, email, name, subscribed_at, status FROM subscribers ORDER BY subscribed_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Subscribers | Admin | <?php echo SITE_NAME; ?></title>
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
      <h1>Newsletter Subscribers</h1>
      <p style="margin-bottom: 1rem;">
        <a href="admin/subscribers.php?export=csv" class="btn">Export CSV</a>
      </p>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Email</th>
              <th>Name</th>
              <th>Subscribed At</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['name'] ?? '-'); ?></td>
              <td><?php echo date('M j, Y g:i A', strtotime($row['subscribed_at'])); ?></td>
              <td><span class="badge badge-<?php echo $row['status'] === 'active' ? 'confirmed' : 'cancelled'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
            </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="5">No subscribers yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
