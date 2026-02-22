// Elite Chauffeur - Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Newsletter form
  const newsletterForm = document.getElementById('newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      const emailInput = this.querySelector('input[name="email"]');
      const nameInput = this.querySelector('input[name="name"]');
      const submitBtn = this.querySelector('button[type="submit"]');
      const msgEl = document.getElementById('subscribe-msg');

      if (!emailInput || !emailInput.value.trim()) {
        if (msgEl) { msgEl.textContent = 'Please enter your email.'; msgEl.className = 'msg error'; }
        return;
      }

      submitBtn.disabled = true;
      submitBtn.textContent = 'Subscribing...';

      try {
        const formData = new FormData();
        formData.append('email', emailInput.value.trim());
        if (nameInput && nameInput.value) formData.append('name', nameInput.value.trim());

        const res = await fetch('api/subscribe.php', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();

        if (msgEl) {
          msgEl.textContent = data.message || (data.success ? 'Thank you for subscribing!' : 'Something went wrong.');
          msgEl.className = 'msg ' + (data.success ? 'success' : 'error');
        }
        if (data.success) this.reset();
      } catch (err) {
        if (msgEl) { msgEl.textContent = 'Network error. Please try again.'; msgEl.className = 'msg error'; }
      }
      submitBtn.disabled = false;
      submitBtn.textContent = 'Subscribe';
    });
  }

  // Booking form - price preview
  const tierSelect = document.querySelector('select[name="service_tier"]');
  const priceDisplay = document.getElementById('price-preview');
  if (tierSelect && priceDisplay) {
    const prices = { economy: 50, business: 100, executive: 200, helicopter: 500 };
    tierSelect.addEventListener('change', function() {
      const v = this.value;
      priceDisplay.textContent = v ? 'From $' + (prices[v] || 0) + '/hour' : '';
    });
  }
});
