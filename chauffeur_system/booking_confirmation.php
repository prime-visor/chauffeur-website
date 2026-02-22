<?php
$page_title = 'Booking Confirmed';
require_once 'includes/config.php';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
  header('Location: ' . BASE_PATH . '/index.php');
  exit;
}

require_once 'includes/db.php';
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
if (!$booking) {
  header('Location: ' . BASE_PATH . '/index.php');
  exit;
}
?>

<style>
  .booking-confirmed {
    max-width: 600px;
    margin: 0 auto;
    padding: 0 1rem;
  }
  
  .confirmation-card {
    background: linear-gradient(135deg, var(--bg-card) 0%, rgba(255,255,255,0.95) 100%);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 2.5rem 2rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    backdrop-filter: blur(10px);
    animation: slideUp 0.5s ease-out;
  }
  
  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .success-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 1.5rem;
  }
  
  .success-icon svg {
    width: 80px;
    height: 80px;
    animation: scaleIn 0.5s ease-out 0.2s both;
  }
  
  @keyframes scaleIn {
    from {
      transform: scale(0);
    }
    to {
      transform: scale(1);
    }
  }
  
  .success-check {
    stroke: #10b981;
    stroke-width: 2;
    stroke-dasharray: 100;
    stroke-dashoffset: 100;
    animation: drawCheck 0.8s ease-in-out 0.5s forwards;
  }
  
  @keyframes drawCheck {
    to {
      stroke-dashoffset: 0;
    }
  }
  
  .msg.success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    padding: 1rem 1.5rem;
    border-radius: 100px;
    font-weight: 500;
    font-size: 1.1rem;
    border: none;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.1);
    display: inline-block;
    margin-bottom: 2rem;
    animation: fadeIn 0.5s ease-out;
  }
  
  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }
  
  .booking-details {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 20px;
    padding: 1.5rem;
    margin: 1.5rem 0;
  }
  
  .detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px dashed rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
  }
  
  .detail-row:hover {
    transform: translateX(5px);
    background: rgba(255, 255, 255, 0.3);
  }
  
  .detail-row:last-child {
    border-bottom: none;
  }
  
  .detail-label {
    font-weight: 600;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .detail-value {
    font-weight: 500;
    color: var(--text-dark);
    text-align: right;
  }
  
  .booking-id {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 12px;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 1.5rem;
  }
  
  .status-badge {
    display: inline-block;
    padding: 0.25rem 1rem;
    border-radius: 100px;
    font-weight: 500;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .status-badge.confirmed {
    background: #dbeafe;
    color: #1e40af;
  }
  
  .btn {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    margin-top: 2rem;
  }
  
  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
  }
  
  .btn i {
    margin-right: 0.5rem;
  }
  
  .print-btn {
    background: white;
    color: var(--text-dark);
    border: 2px solid var(--border);
    margin-left: 1rem;
    box-shadow: none;
  }
  
  .print-btn:hover {
    background: var(--bg-light);
    color: var(--text-dark);
    border-color: var(--primary);
  }
  
  @media print {
    .btn, .print-btn, .page-header, footer {
      display: none !important;
    }
    
    .confirmation-card {
      box-shadow: none;
      border: 1px solid #ddd;
    }
  }
</style>

<div class="page-header">
  <h1>Booking Confirmed! 🎉</h1>
  <p>Thank you for choosing <?php echo SITE_NAME; ?></p>
</div>

<div class="booking-confirmed">
  <div class="confirmation-card">
    <div class="success-icon">
      <svg viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="45" fill="none" stroke="#10b981" stroke-width="2"/>
        <path class="success-check" d="M30 50 L45 65 L70 35" fill="none"/>
      </svg>
    </div>
    
    <div style="text-align: center;">
      <div class="msg success">
        ✨ Your booking has been received! We'll confirm shortly.
      </div>
    </div>
    
    <div style="text-align: center;">
      <span class="booking-id">#<?php echo $booking['id']; ?></span>
    </div>
    
    <div class="booking-details">
      <div class="detail-row">
        <span class="detail-label">👤 Client Name</span>
        <span class="detail-value"><?php echo htmlspecialchars($booking['client_name']); ?></span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">📍 Pickup Location</span>
        <span class="detail-value"><?php echo htmlspecialchars($booking['pickup_location']); ?></span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">🏁 Drop-off Location</span>
        <span class="detail-value"><?php echo htmlspecialchars($booking['dropoff_location']); ?></span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">🚗 Service Type</span>
        <span class="detail-value"><?php echo ucfirst($booking['service_tier']); ?></span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">📅 Date & Time</span>
        <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($booking['pickup_time'])); ?></span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">💰 Rate</span>
        <span class="detail-value">$<?php echo number_format($booking['amount'], 2); ?>/hour</span>
      </div>
      
      <div class="detail-row">
        <span class="detail-label">📊 Status</span>
        <span class="detail-value">
          <span class="status-badge confirmed"><?php echo ucfirst($booking['status']); ?></span>
        </span>
      </div>
    </div>
    
    <div style="text-align: center; display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
      <a href="index.php" class="btn">
        <i>←</i> Back to Home
      </a>
      <button onclick="window.print()" class="btn print-btn"style="color:black;">
        <i>🖨️</i> Print Details
      </button>
    </div>
    
    <p style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.875rem;color:green;">
      A confirmation email has been sent to your registered email address.
    </p>
  </div>
</div>

<script>
  // Optional: Add confetti effect on load
  document.addEventListener('DOMContentLoaded', function() {
    // Simple confetti simulation
    console.log('🎉 Booking confirmed!');
    
    // You can add actual confetti library here if desired
    // Example with canvas-confetti if you include it:
    // confetti({
    //   particleCount: 100,
    //   spread: 70,
    //   origin: { y: 0.6 }
    // });
  });
</script>

<?php require_once 'includes/footer.php'; ?>