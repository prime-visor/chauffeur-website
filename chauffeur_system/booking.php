<?php
session_start();
$page_title = 'Book a Ride';
require_once 'includes/config.php';
require_once 'includes/header.php';

$preset_tier = $_GET['tier'] ?? '';
$valid_tiers = ['economy', 'business', 'executive', 'helicopter'];
if (!in_array($preset_tier, $valid_tiers)) $preset_tier = '';
?>

  <div class="page-header">
    <h1>Book a Chauffeur</h1>
    <p>Reserve your luxury ride — we'll take care of the rest</p>
  </div>

  <section class="booking-section">
    <?php if (!empty($_SESSION['booking_error'])): ?>
      <div class="msg error" style="margin-bottom: 1rem;"><?php echo htmlspecialchars($_SESSION['booking_error']); unset($_SESSION['booking_error']); ?></div>
    <?php endif; ?>
    <form method="POST" action="process_booking.php">
      <div class="form-row">
        <div class="form-group">
          <label>Your Name *</label>
          <input type="text" name="client_name" required placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['client_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="client_email" required placeholder="john@example.com" value="<?php echo htmlspecialchars($_POST['client_email'] ?? ''); ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Phone *</label>
          <input type="tel" name="client_phone" required placeholder="+1 555 123 4567" value="<?php echo htmlspecialchars($_POST['client_phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Service Tier *</label>
          <select name="service_tier" required>
            <option value="">-- Select Tier --</option>
            <option value="economy" <?php echo $preset_tier === 'economy' ? 'selected' : ''; ?>>Economy - From $50/hour</option>
            <option value="business" <?php echo $preset_tier === 'business' ? 'selected' : ''; ?>>Business - From $100/hour</option>
            <option value="executive" <?php echo $preset_tier === 'executive' ? 'selected' : ''; ?>>Executive - From $200/hour</option>
            <option value="helicopter" <?php echo $preset_tier === 'helicopter' ? 'selected' : ''; ?>>Helicopter - From $500/hour</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Pickup Location *</label>
        <input type="text" name="pickup_location" required placeholder="e.g. JFK Airport, Terminal 2" value="<?php echo htmlspecialchars($_POST['pickup_location'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Drop-off Location *</label>
        <input type="text" name="dropoff_location" required placeholder="e.g. Downtown Manhattan" value="<?php echo htmlspecialchars($_POST['dropoff_location'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Pickup Date & Time *</label>
        <input type="datetime-local" name="pickup_time" required value="<?php echo htmlspecialchars($_POST['pickup_time'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Special Requests</label>
        <textarea name="special_requests" placeholder="Child seat, wheelchair, extra luggage..."><?php echo htmlspecialchars($_POST['special_requests'] ?? ''); ?></textarea>
      </div>
      <p id="price-preview" style="color: var(--accent); margin-bottom: 1rem;"></p>
      <button type="submit" class="btn btn-primary">Submit Booking</button>
    </form>
  </section>

<?php require_once 'includes/footer.php'; ?>
