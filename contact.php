<?php
// Database connection (for storing messages if needed)
$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    // Continue without database connection
}

// Process form submission
$alert_type = '';
$alert_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Basic server-side validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    if (empty($errors)) {
        // Here you would typically save to database or send email
        // For demo purposes, we'll just show a success message
        
        $alert_type = 'success';
        $alert_message = 'Thank you for your message! We will get back to you soon.';
        
        // Clear form fields
        $name = $email = $message = '';
    } else {
        $alert_type = 'danger';
        $alert_message = 'Please fix the following errors:<br>' . implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - City Events Guide</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/contact.css">
</head>

<body class="ltr">
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <div class="logo-icon rounded-circle d-flex align-items-center justify-content-center me-2">
                    <i class="fas fa-calendar-alt text-white"></i>
                </div>
                <span>Events Guide</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link fw-medium" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="events.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium active" href="contact.php">Contact</a></li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <!-- Dark Mode Toggle -->
                    <button class="btn btn-outline-secondary me-3 border-0" id="darkModeToggle">
                        <i class="fas fa-moon"></i> Dark Mode
                    </button>
                    
                    <!-- Admin Panel -->
                    <a href="admin/login.php" class="btn btn-custom rounded-pill px-3">
                        <i class="fas fa-cog me-1"></i>
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header bg-custom text-white py-5" style="margin-top: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-3">Contact Us</h1>
                    <p class="lead mb-4">Get in touch with our team. We're here to help with any questions about events or our platform.</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                    <img src="https://ichef.bbci.co.uk/news/raw/cpsprodpb/bbb1/live/046c2900-5143-11ee-b3da-11329d550b2e.jpg" 
                         alt="Contact Us" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info Section -->
    <section class="section-py">
        <div class="container">
            <!-- Alert Messages -->
            <?php if (!empty($alert_message)): ?>
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo $alert_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-custom text-white py-3">
                            <h3 class="mb-0"><i class="fas fa-envelope me-2"></i>Send us a Message</h3>
                        </div>
                        <div class="card-body p-4">
                            <form id="contactForm" method="POST" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="name" 
                                                   name="name" 
                                                   value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                                   placeholder="Enter your full name"
                                                   required>
                                            <div class="invalid-feedback" id="nameError">
                                                Please provide your name.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" 
                                                   class="form-control" 
                                                   id="email" 
                                                   name="email" 
                                                   value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                                   placeholder="Enter your email address"
                                                   required>
                                            <div class="invalid-feedback" id="emailError">
                                                Please provide a valid email address.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                            <textarea class="form-control" 
                                                      id="message" 
                                                      name="message" 
                                                      rows="6" 
                                                      placeholder="Tell us about your inquiry..."
                                                      required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                            <div class="invalid-feedback" id="messageError">
                                                Please enter your message.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter">
                                            <label class="form-check-label" for="newsletter">
                                                Subscribe to our newsletter for event updates
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-custom btn-lg px-4">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary btn-lg px-4 ms-2">
                                            <i class="fas fa-redo me-2"></i>Reset Form
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="contact-info">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body text-center p-4">
                                <div class="contact-icon mb-3">
                                    <i class="fas fa-envelope fa-2x text-custom"></i>
                                </div>
                                <h5 class="fw-bold">Email Us</h5>
                                <p class="text-muted mb-2">General Inquiries</p>
                                <a href="mailto:info@cityevents.com" class="text-custom fw-bold text-decoration-none">info@cityevents.com</a>
                                <p class="text-muted mt-3 mb-2">Event Submissions</p>
                                <a href="mailto:events@cityevents.com" class="text-custom fw-bold text-decoration-none">events@cityevents.com</a>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body text-center p-4">
                                <div class="contact-icon mb-3">
                                    <i class="fas fa-phone fa-2x text-custom"></i>
                                </div>
                                <h5 class="fw-bold">Call Us</h5>
                                <p class="text-muted mb-2">Customer Support</p>
                                <a href="tel:+966123456789" class="text-custom fw-bold text-decoration-none">+93 0932429881</a>
                                <p class="text-muted mt-3 mb-2">Business Hours</p>
                                <p class="mb-0 fw-bold">Sun - Thu: 9AM - 6PM</p>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center p-4">
                                <div class="contact-icon mb-3">
                                    <i class="fas fa-share-alt fa-2x text-custom"></i>
                                </div>
                                <h5 class="fw-bold">Follow Us</h5>
                                <p class="text-muted mb-3">Stay connected on social media</p>
                                <div class="social-links d-flex justify-content-center">
                                    <a href="#" class="social-link me-3" title="Facebook">
                                        <i class="fab fa-facebook-f fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-link me-3" title="Twitter">
                                        <i class="fab fa-twitter fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-link me-3" title="Instagram">
                                        <i class="fab fa-instagram fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-link" title="LinkedIn">
                                        <i class="fab fa-linkedin-in fa-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-py bg-light-custom">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item border-0 shadow-sm mb-3" data-aos="fade-up">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How do I submit an event to your platform?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can submit events through our event submission form. Make sure to provide complete details including date, time, location, and a description. Events are typically reviewed within 24-48 hours.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 2 -->
                        <div class="accordion-item border-0 shadow-sm mb-3" data-aos="fade-up" data-aos-delay="100">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Is there a fee for listing events?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Basic event listings are free for community and non-profit organizations. Premium listings with enhanced visibility are available for businesses and require a small fee.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 3 -->
                        <div class="accordion-item border-0 shadow-sm mb-3" data-aos="fade-up" data-aos-delay="200">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    How can I promote my event on your platform?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We offer various promotion options including featured listings, social media promotion, and newsletter inclusion. Contact our marketing team for details.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 4 -->
                        <div class="accordion-item border-0 shadow-sm" data-aos="fade-up" data-aos-delay="300">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    What types of events do you feature?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We feature a wide range of events including music concerts, art exhibitions, sports events, educational workshops, business conferences, family activities, and community gatherings.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="section-py">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Visit Our Office</h2>
                <p class="section-subtitle">We'd love to see you in person</p>
            </div>

            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <div class="card shadow-sm border-0 overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-8">
                                <div class="map-placeholder bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                                    <div class="text-center">
                                        <i class="fas fa-map-marker-alt fa-3x text-custom mb-3"></i>
                                        <h5 class="fw-bold">Interactive Map</h5>
                                        <p class="text-muted">Map would be embedded here</p>
                                        <p class="fw-bold text-dark">123 Event Street, City Center<br>Damascus, Syria</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-body p-4 h-100 d-flex flex-column">
                                    <h5 class="fw-bold mb-3">Office Information</h5>
                                    <div class="office-info mb-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-clock text-custom me-3 mt-1"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Business Hours</h6>
                                                <p class="mb-0">Sunday - Thursday: 9:00 AM - 6:00 PM</p>
                                                <p class="mb-0">Friday - Saturday: Closed</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-map-marker-alt text-custom me-3 mt-1"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Address</h6>
                                                <p class="mb-0">123 Event Street<br>City Center, Damascus<br>Syria</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start">
                                            <i class="fas fa-info-circle text-custom me-3 mt-1"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Parking Information</h6>
                                                <p class="mb-0">Free parking available in the building garage. Visitor spots are located on level 2.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-custom w-100 mb-2">
                                            <i class="fas fa-directions me-2"></i>Get Directions
                                        </a>
                                        <a href="tel:+966123456789" class="btn btn-outline-custom w-100">
                                            <i class="fas fa-phone me-2"></i>Call Office
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-py bg-custom text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8" data-aos="fade-up">
                    <h2 class="display-5 fw-bold mb-4">Still Have Questions?</h2>
                    <p class="lead mb-4">We're here to help you with any questions about events, submissions, or our platform.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="mailto:info@cityevents.com" class="btn btn-light btn-lg rounded-pill px-4">
                            <i class="fas fa-envelope me-2"></i>Email Us
                        </a>
                        <a href="tel:+966123456789" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom pt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="logo-icon rounded-circle d-flex align-items-center justify-content-center me-2">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-white">Events Guide</h5>
                    </div>
                    <p class="footer-text mb-4">
                        A comprehensive platform to discover and explore events and activities in your city.
                    </p>
                    <div class="social-links">
                        <a href="#" class="footer-link me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="footer-link me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="footer-link me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="footer-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3 text-white">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="footer-link text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="events.php" class="footer-link text-decoration-none">Events</a></li>
                        <li class="mb-2"><a href="about.php" class="footer-link text-decoration-none">About</a></li>
                        <li class="mb-2"><a href="contact.php" class="footer-link text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3 text-white">Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="events.php?category=Music" class="footer-link text-decoration-none">Music</a></li>
                        <li class="mb-2"><a href="events.php?category=Sports" class="footer-link text-decoration-none">Sports</a></li>
                        <li class="mb-2"><a href="events.php?category=Art" class="footer-link text-decoration-none">Art</a></li>
                        <li class="mb-2"><a href="events.php?category=Family" class="footer-link text-decoration-none">Family</a></li>
                        <li class="mb-2"><a href="events.php?category=Technology" class="footer-link text-decoration-none">Technology</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3 text-white">Contact Us</h5>
                    <ul class="list-unstyled footer-text">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-custom me-2"></i>
                            <span>City, Damascus</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-phone text-custom me-2"></i>
                            <span>0932429881</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-envelope text-custom me-2"></i>
                            <span>info@cityevents.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4 border-light">
            
            <div class="row align-items-center py-3">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 footer-text">
                        Copyright © <?php echo date('Y'); ?> Events Guide. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="footer-link text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="footer-link text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" class="btn btn-custom rounded-circle shadow scroll-top-btn">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- JavaScript Links -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/contact.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>