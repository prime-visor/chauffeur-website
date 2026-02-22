<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$stats = [
  'bookings' => $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0],
  'pending' => $conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetch_row()[0],
  'subscribers' => $conn->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'")->fetch_row()[0],
];

$recent = $conn->query("SELECT id, client_name, pickup_location, dropoff_location, service_tier, pickup_time, status, created_at FROM bookings ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Dashboard | Admin | <?php echo SITE_NAME; ?></title>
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
      <h1>Dashboard</h1>

      <div class="services-grid" style="margin: 2rem 0;">
        <div class="service-card">
          <h3>Total Bookings</h3>
          <p style="font-size: 2rem; color: var(--accent);"><?php echo $stats['bookings']; ?></p>
        </div>
        <div class="service-card">
          <h3>Pending Bookings</h3>
          <p style="font-size: 2rem; color: #fbbf24;"><?php echo $stats['pending']; ?></p>
        </div>
        <div class="service-card">
          <h3>Subscribers</h3>
          <p style="font-size: 2rem; color: var(--accent);"><?php echo $stats['subscribers']; ?></p>
        </div>
      </div>

      <h2 style="margin-top: 3rem;">Recent Bookings</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Client</th>
              <th>Pickup</th>
              <th>Drop-off</th>
              <th>Tier</th>
              <th>Date/Time</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $recent->fetch_assoc()): ?>
            <tr>
              <td>#<?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['client_name']); ?></td>
              <td><?php echo htmlspecialchars(substr($row['pickup_location'], 0, 30)); ?></td>
              <td><?php echo htmlspecialchars(substr($row['dropoff_location'], 0, 30)); ?></td>
              <td><?php echo ucfirst($row['service_tier']); ?></td>
              <td><?php echo date('M j, g:i A', strtotime($row['pickup_time'])); ?></td>
              <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
              <td><a href="admin/booking_detail.php?id=<?php echo $row['id']; ?>">View</a></td>
            </tr>
            <?php endwhile; ?>
            <?php if ($stats['bookings'] == 0): ?>
            <tr><td colspan="8">No bookings yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
