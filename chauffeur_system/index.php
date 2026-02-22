<?php
$page_title = 'Home';
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<style>
/* Additional styles for enhanced beauty */
:root {
    --gold: #c5a572;
    --dark: #1a1a1a;
    --light: #f9f9f9;
    --transition: all 0.3s ease;
}

.hero {
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1563720223185-11003d0e4c47?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 90vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: white;
    padding: 0 20px;
    position: relative;
}

.hero h1 {
    font-size: 4rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    animation: fadeInUp 1s ease;
}

.hero p {
    font-size: 1.2rem;
    max-width: 700px;
    margin-bottom: 2rem;
    animation: fadeInUp 1s ease 0.2s both;
}

.hero .btn {
    margin: 0 10px;
    animation: fadeInUp 1s ease 0.4s both;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 50px 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.service-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: var(--transition);
    position: relative;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(197, 165, 114, 0.2);
}

.service-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: var(--transition);
}

.service-card:hover img {
    transform: scale(1.05);
}

.service-card h3 {
    font-size: 1.5rem;
    margin: 20px 20px 10px;
    color: var(--dark);
    position: relative;
    display: inline-block;
}

.service-card h3:after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 40px;
    height: 2px;
    background: var(--gold);
}

.service-card p {
    padding: 0 20px;
    color: #666;
    line-height: 1.6;
}

.service-card .price {
    display: inline-block;
    margin: 15px 20px 20px;
    padding: 5px 15px;
    background: var(--gold);
    color: white;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1.1rem;
}

/* Testimonials Section */
.testimonials-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 80px 20px;
    text-align: center;
}

.testimonials-slider {
    max-width: 900px;
    margin: 50px auto;
    position: relative;
    overflow: hidden;
}

.testimonials-container {
    display: flex;
    transition: transform 0.5s ease;
}

.testimonial-card {
    min-width: 100%;
    padding: 30px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    text-align: center;
}

.testimonial-img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin: 0 auto 20px;
    overflow: hidden;
    border: 3px solid var(--gold);
}

.testimonial-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.testimonial-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    font-style: italic;
    margin-bottom: 20px;
    position: relative;
}

.testimonial-content:before,
.testimonial-content:after {
    content: '"';
    font-size: 2rem;
    color: var(--gold);
    font-family: serif;
}

.testimonial-author {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 5px;
}

.testimonial-position {
    color: var(--gold);
    font-size: 0.9rem;
}

.slider-dots {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ccc;
    cursor: pointer;
    transition: var(--transition);
}

.dot.active {
    background: var(--gold);
    transform: scale(1.2);
}

.slider-arrows {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.arrow {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: 2px solid var(--gold);
    color: var(--gold);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    font-size: 1.2rem;
}

.arrow:hover {
    background: var(--gold);
    color: white;
}

.cta-section {
    background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
    padding: 80px 20px;
    text-align: center;
}

.newsletter-form {
    max-width: 500px;
    margin: 30px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}

.newsletter-form input {
    padding: 15px 20px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    flex: 1 1 200px;
}

.newsletter-form input:focus {
    outline: 2px solid var(--gold);
}

.msg {
    margin-top: 20px;
    padding: 10px;
    border-radius: 5px;
    background: rgba(197, 165, 114, 0.2);
    border: 1px solid var(--gold);
    color: var(--gold);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.5rem;
    }
    
    .hero p {
        font-size: 1rem;
    }
    
    .newsletter-form input {
        flex: 1 1 100%;
    }
}
</style>

<section class="hero">
    <h1>Premium Chauffeur Service</h1>
    <p>Experience luxury travel with our fleet of executive vehicles. From airport transfers to corporate events — ride in style.</p>
    <div>
        <a href="booking.php" class="btn btn-primary">Book Now</a>
        <a href="services.php" class="btn">Our Services</a>
    </div>
</section>

<section id="services">
    <h2 class="section-title serif">Our Services</h2>
    <div class="services-grid">
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1613859492095-85d9944f09f6?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Economy Service - Toyota Camry">
            <h3>Economy</h3>
            <p>Comfortable and reliable vehicles for everyday travel and airport transfers. Perfect for budget-conscious travelers.</p>
            <span class="price">From $50/hour</span>
        </div>
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1609521247503-8de40462e427?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Business Service - Mercedes E-Class">
            <h3>Business</h3>
            <p>Professional business-class vehicles for corporate clients and meetings. Wi-Fi, refreshments, and privacy included.</p>
            <span class="price">From $100/hour</span>
        </div>
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1656426650699-a76ffe479608?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Executive Service - Rolls Royce">
            <h3>Executive</h3>
            <p>Luxury sedans for VIPs, weddings, and special occasions. Experience ultimate comfort and prestige.</p>
            <span class="price">From $200/hour</span>
        </div>
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1607525884336-66ccfac7ab56?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Helicopter Service - Luxury Helicopter">
            <h3>Helicopter</h3>
            <p>Exclusive helicopter service for the ultimate premium experience. Skip the traffic and enjoy aerial views.</p>
            <span class="price">From $500/hour</span>
        </div>
    </div>
</section>

<section class="testimonials-section">
    <h2 class="section-title serif">What Our Clients Say</h2>
    <div class="testimonials-slider">
        <div class="testimonials-container" id="testimonialContainer">
            <div class="testimonial-card">
                <div class="testimonial-img">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="John Anderson - CEO">
                </div>
                <div class="testimonial-content">
                    Absolutely exceptional service! The chauffeur was professional, the car was immaculate, and the journey was smooth. Will definitely use again.
                </div>
                <div class="testimonial-author">John Anderson</div>
                <div class="testimonial-position">CEO, TechCorp</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-img">
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8d29tYW58ZW58MHx8MHx8fDA%3D" alt="Sarah Williams - Travel Blogger">
                </div>
                <div class="testimonial-content">
                    The helicopter service was breathtaking! Perfect for our anniversary. The team went above and beyond to make it special.
                </div>
                <div class="testimonial-author">Sarah Williams</div>
                <div class="testimonial-position">Travel Blogger</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-img">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Michael Chen - Investment Banker">
                </div>
                <div class="testimonial-content">
                    As a frequent business traveler, I've tried many services. This one stands out for its punctuality, comfort, and attention to detail.
                </div>
                <div class="testimonial-author">Michael Chen</div>
                <div class="testimonial-position">Investment Banker</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-img">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Emma Thompson - Wedding Planner">
                </div>
                <div class="testimonial-content">
                    We use this service for all our VIP wedding clients. Always reliable, luxurious, and the photographers love the classic car fleet!
                </div>
                <div class="testimonial-author">Emma Thompson</div>
                <div class="testimonial-position">Wedding Planner</div>
            </div>
        </div>
        
        <div class="slider-dots" id="sliderDots">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
        </div>
        
        <div class="slider-arrows">
            <span class="arrow" onclick="changeSlide(-1)">←</span>
            <span class="arrow" onclick="changeSlide(1)">→</span>
        </div>
    </div>
</section>

<section id="subscribe" class="cta-section">
    <h2 class="section-title serif">Stay Updated</h2>
    <p>Subscribe for exclusive offers, new routes, and premium updates.</p>
    <form id="newsletter-form" class="newsletter-form">
        <input type="text" name="name" placeholder="Your name (optional)">
        <input type="email" name="email" placeholder="Your email" required>
        <button type="submit" class="btn btn-primary">Subscribe</button>
    </form>
    <div id="subscribe-msg" class="msg" style="display:none;"></div>
</section>

<script>
// Testimonial Slider
let currentIndex = 0;
const testimonials = document.querySelectorAll('.testimonial-card');
const container = document.getElementById('testimonialContainer');
const dots = document.querySelectorAll('.dot');

function updateSlider() {
    container.style.transform = `translateX(-${currentIndex * 100}%)`;
    
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
    });
}

function changeSlide(direction) {
    currentIndex = (currentIndex + direction + testimonials.length) % testimonials.length;
    updateSlider();
}

function currentSlide(index) {
    currentIndex = index;
    updateSlider();
}

// Auto slide
let slideInterval = setInterval(() => {
    changeSlide(1);
}, 5000);

// Pause auto slide on hover
document.querySelector('.testimonials-slider').addEventListener('mouseenter', () => {
    clearInterval(slideInterval);
});

document.querySelector('.testimonials-slider').addEventListener('mouseleave', () => {
    slideInterval = setInterval(() => {
        changeSlide(1);
    }, 5000);
});

// Newsletter form submission
document.getElementById('newsletter-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const msgDiv = document.getElementById('subscribe-msg');
    const email = this.email.value;
    const name = this.name.value || 'Valued Customer';
    
    msgDiv.style.display = 'block';
    msgDiv.innerHTML = `Thank you ${name}! We've sent a confirmation to ${email}.`;
    msgDiv.style.background = 'rgba(76, 175, 80, 0.2)';
    msgDiv.style.borderColor = '#4CAF50';
    msgDiv.style.color = '#4CAF50';
    
    // Reset form
    this.reset();
    
    // Hide message after 5 seconds
    setTimeout(() => {
        msgDiv.style.display = 'none';
    }, 5000);
});

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>