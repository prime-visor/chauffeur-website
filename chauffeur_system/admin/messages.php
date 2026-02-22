<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$result = $conn->query("SELECT id, name, email, subject, message, created_at, status FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title>Contact Messages | Admin | <?php echo SITE_NAME; ?></title>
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
      <h1>Contact Messages</h1>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>
              <td><?php echo htmlspecialchars($row['subject'] ?? '-'); ?></td>
              <td><?php echo htmlspecialchars(substr($row['message'], 0, 80)) . (strlen($row['message']) > 80 ? '...' : ''); ?></td>
              <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
              <td><span class="badge badge-<?php echo $row['status'] === 'new' ? 'pending' : 'completed'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
            </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="7">No contact messages yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
