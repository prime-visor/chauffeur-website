<?php if (!defined('SITE_NAME')) require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo SITE_URL; ?>/">
  <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <a href="index.php" class="logo"><?php echo SITE_NAME; ?> <span>Service</span></a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="booking.php">Book Now</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
    <a href="booking.php" class="btn btn-primary">Book a Ride</a>
  </nav>
