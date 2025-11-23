<?php
// ===========================================
// HEADER.PHP
// ===========================================

// Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Optional: Get logged-in user name
$welcome_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Guest';
include 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/styles.css">

<!-- Banner Section -->
<section class="banner">
    <img src="assets/images/banner.jpg" alt="Delicious catering spread">
    <h1>Welcome to Birthday Services</h1>
    <p>Delightful celebrations made easy. From intimate birthdays to grand parties, we bring your dream event to life.</p>
    <a href="booking.php" class="btn">Book Now</a>
</section>

<!-- Services Section -->
<section class="content">
    <h1>Why Choose Us?</h1>
    <p>Experience stress-free birthday celebration with creative themes and professional service.</p>
    <div class="menu-grid">
        <div class="menu-item">
            <h3>Custom Themes</h3>
            <p>Personalized decorations and setups to match your style</p>
        </div>
        <div class="menu-item">
            <h3>Professional Staff</h3>
            <p>See our past successes.</p>
        </div>
        <div class="menu-item">
            <h3>Memorable Experience</h3>
            <p>Friendly and experienced team ensuring a smooth event</p>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="content">
    <h1>About Us</h1>
    <img src="assets/images/logo.png" alt="Our team" title="The Professional Team" style="width: 200px; display: block; margin: 0 auto 2rem;">
    
    <p>Make your special day memorable with our professional birthday service. We provide complete event planning from decorations and catering to entertainment, ensuring a seamless and enjoyable celebration tailored to your needs.</p>
    
    <ul>
        <li>Theme decorations and setup</li>
        <li>Professional event planners and staff</li>
        <li>Fun games and entertainment</li>
    </ul>
    
    <blockquote>"The birthday service was amazing! Everything was well-organized, and the decorations were beautiful. The team made our celebration stress-free and unforgettable. Highly recommended!" <br>— *Happy Customer, L. & M. Dela Cruz*</blockquote>
</section>

<!-- Services Offered Section -->
<section class="content">
    <h1>Our Services</h1>
    <p>We offer a wide range of catering and event planning services to make your birthday celebration one to remember.</p>
    <div class="service-grid">
        <div class="service-item">
            <h3>Catering</h3>
            <p>Delicious catering services with a variety of options for every taste and preference.</p>
        </div>
        <div class="service-item">
            <h3>Event Planning</h3>
            <p>Complete event planning including theme design, décor, and coordination.</p>
        </div>
        <div class="service-item">
            <h3>Entertainment</h3>
            <p>Fun games, activities, and entertainment to keep your guests engaged and having fun.</p>
        </div>
        <div class="service-item">
            <h3>Venue Decoration</h3>
            <p>From tables to the stage, we handle all aspects of venue decoration to suit your theme.</p>
        </div>
        <div class="service-item">
            <h3>Photography</h3>
            <p>Capture every beautiful moment with our professional photography services.</p>
        </div>
        <div class="service-item">
            <h3>Custom Cakes</h3>
            <p>Custom-designed cakes that fit perfectly with your event's theme and style.</p>
        </div>
    </div>
</section>

<!-- Decoration Gallery Section -->
<section class="content">
    <h1>Our Decoration Gallery</h1>
    <div class="gallery-grid">
        <div class="gallery-item"><img src="assets/images/gallery1.jpg" alt="Gallery Image 1"></div>
        <div class="gallery-item"><img src="assets/images/gallery2.jpg" alt="Gallery Image 2"></div>
        <div class="gallery-item"><img src="assets/images/gallery3.jpg" alt="Gallery Image 3"></div>
        <div class="gallery-item"><img src="assets/images/gallery4.jpg" alt="Gallery Image 4"></div>
        <div class="gallery-item"><img src="assets/images/gallery5.jpg" alt="Gallery Image 5"></div>
        <div class="gallery-item"><img src="assets/images/gallery6.jpg" alt="Gallery Image 6"></div>
    </div>
</section>

<!-- Venue Gallery Section -->
<section class="content">
    <h1>Our Venue Gallery</h1>
    <div class="gallery-grid">
        <div class="gallery-item"><img src="assets/images/venue1.jpg" alt="Venue Image 1"></div>
        <div class="gallery-item"><img src="assets/images/venue2.jpg" alt="Venue Image 2"></div>
        <div class="gallery-item"><img src="assets/images/venue3.jpg" alt="Venue Image 3"></div>
        <div class="gallery-item"><img src="assets/images/venue4.jpg" alt="Venue Image 4"></div>
        <div class="gallery-item"><img src="assets/images/venue5.jpg" alt="Venue Image 5"></div>
        <div class="gallery-item"><img src="assets/images/venue6.jpg" alt="Venue Image 6"></div>
    </div>
</section>

<!-- Contact Section -->
<section class="content">
    <h1>Contact Us</h1>
    <p>If you have any questions or would like to book our services, feel free to get in touch with us!</p>
    <form action="save_message.php" method="POST">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn">Send Message</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
