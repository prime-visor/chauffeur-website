<?php
$page_title = 'Services';
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

  <div class="page-header">
    <h1>Our Services</h1>
    <p>Choose the perfect ride for your needs</p>
  </div>

  <section>
    <div class="services-grid">
      <div class="service-card">
        <h3>Economy</h3>
        <p>Ideal for airport transfers, business trips, and daily commutes. Clean, comfortable vehicles with professional drivers.</p>
        <span class="price">From $50/hour</span>
        <br><a href="booking.php?tier=economy" class="btn" style="margin-top:1rem;">Book Economy</a>
      </div>
      <div class="service-card">
        <h3>Business</h3>
        <p>Business-class sedans for corporate clients. Impress clients and colleagues with a polished, professional ride.</p>
        <span class="price">From $100/hour</span>
        <br><a href="booking.php?tier=business" class="btn" style="margin-top:1rem;">Book Business</a>
      </div>
      <div class="service-card">
        <h3>Executive</h3>
        <p>Top-tier luxury vehicles for VIPs, weddings, anniversaries, and special events. Arrive in style.</p>
        <span class="price">From $200/hour</span>
        <br><a href="booking.php?tier=executive" class="btn" style="margin-top:1rem;">Book Executive</a>
      </div>
      <div class="service-card">
        <h3>Helicopter</h3>
        <p>Skip the traffic. Our helicopter service offers the ultimate in speed and exclusivity for discerning clients.</p>
        <span class="price">From $500/hour</span>
        <br><a href="booking.php?tier=helicopter" class="btn" style="margin-top:1rem;">Book Helicopter</a>
      </div>
    </div>
  </section>

  <section id="subscribe" class="cta-section">
    <h2 class="section-title serif">Subscribe for Updates</h2>
    <form id="newsletter-form" class="newsletter-form">
      <input type="text" name="name" placeholder="Your name (optional)">
      <input type="email" name="email" placeholder="Your email" required>
      <button type="submit" class="btn btn-primary">Subscribe</button>
    </form>
    <div id="subscribe-msg" class="msg" style="display:block;"></div>
  </section>

<?php require_once 'includes/footer.php'; ?>
