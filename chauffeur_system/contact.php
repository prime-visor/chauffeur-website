<?php
$page_title = 'Contact';
require_once 'includes/config.php';
require_once 'includes/header.php';

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if (!$name || !$email || !$message) {
    $error = 'Please fill in name, email, and message.';
  } else {
    require_once 'includes/db.php';
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    if ($stmt->execute()) {
      $success = 'Thank you! Your message has been sent. We will get back to you soon.';
    } else {
      $error = 'Could not send message. Please try again.';
    }
  }
}
?>

  <div class="page-header">
    <h1>Contact Us</h1>
    <p>Get in touch — we're here to help</p>
  </div>

  <section>
    <div class="contact-grid">
      <div class="contact-info">
        <h3>Get in Touch</h3>
        <p><strong>Email:</strong> info@<?php echo strtolower(SITE_NAME); ?>.com</p>
        <p><strong>Phone:</strong> +1 (555) 123-4567</p>
        <p><strong>Hours:</strong> 24/7 availability</p>
      </div>
      <form method="POST" action="" style="background: var(--bg-card); padding: 2rem; border: 1px solid var(--border);">
        <?php if ($success): ?><div class="msg success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="msg error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <div class="form-group">
          <label>Name *</label>
          <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Subject</label>
          <input type="text" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Message *</label>
          <textarea name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
      </form>
    </div>
  </section>

<?php require_once 'includes/footer.php'; ?>
