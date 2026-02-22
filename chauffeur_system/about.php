<?php
$page_title = 'About Us';
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

  <div class="page-header">
    <h1>About Us</h1>
    <p>Luxury chauffeur service you can trust</p>
  </div>

  <section>
    <h2 class="section-title serif">Our Story</h2>
    <p style="max-width: 700px; margin: 0 auto 1.5rem; color: var(--text-muted);">
      <?php echo SITE_NAME; ?> has been providing premium chauffeur services for over a decade. We specialize in airport transfers, corporate travel, weddings, and executive transportation. Our professional drivers and meticulously maintained fleet ensure a seamless, luxurious experience every time.
    </p>
    <p style="max-width: 700px; margin: 0 auto; color: var(--text-muted);">
      Whether you need a reliable ride to the airport or a VIP escort for a special event, we deliver excellence with discretion and style.
    </p>
  </section>

  <section>
    <h2 class="section-title serif">Why Choose Us</h2>
    <div class="services-grid">
      <div class="service-card">
        <h3>Professional Drivers</h3>
        <p>Trained, punctual, and courteous chauffeurs with years of experience.</p>
      </div>
      <div class="service-card">
        <h3>Premium Fleet</h3>
        <p>Executive sedans, SUVs, and helicopters maintained to the highest standards.</p>
      </div>
      <div class="service-card">
        <h3>24/7 Availability</h3>
        <p>Book anytime for airport pickups, late-night events, or urgent travel.</p>
      </div>
    </div>
  </section>

<?php require_once 'includes/footer.php'; ?>
