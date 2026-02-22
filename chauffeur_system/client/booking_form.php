<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Book a Ride</title></head>
<body>
  <h2>Book a Chauffeur or Helicopter</h2>
  <form action="submit_booking.php" method="POST">
    <input type="text" name="pickup_location" required>
    <input type="text" name="dropoff_location" required>
    <select name="service_tier" required>
      <option value="">-- Select Tier --</option>
      <option value="economy">Economy</option>
      <option value="business">Business</option>
      <option value="executive">Executive</option>
      <option value="helicopter">Helicopter</option>
    </select>
    <input type="datetime-local" name="pickup_time" required>
    <button type="submit">Submit Booking</button>
  </form>
</body>
</html>