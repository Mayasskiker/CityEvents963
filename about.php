<?php
// Database connection (if needed for team members or policies)
$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    // Continue without database connection for static content
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - City Events Guide</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/about.css">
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
                    <li class="nav-item"><a class="nav-link fw-medium active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="contact.php">Contact</a></li>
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
                    <h1 class="display-4 fw-bold mb-3">About Events Guide</h1>
                    <p class="lead mb-4">Discover our mission, meet our team, and learn about our policies for creating memorable events.</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">About</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=300&fit=crop&auto=format" 
                         alt="About Us" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section-py">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title text-start mb-4">Our Vision & Mission</h2>
                    <p class="mb-4">
                        At Events Guide, we believe that memorable experiences bring people together and create lasting connections. 
                        Our platform was born from a simple idea: to make discovering and participating in local events easier than ever before.
                    </p>
                    <p class="mb-4">
                        We strive to be the most comprehensive and trusted source for events in your city, connecting communities 
                        through shared experiences and creating opportunities for growth, learning, and entertainment.
                    </p>
                    <div class="row mt-5">
                        <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-bullseye fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold">Our Mission</h5>
                                    <p class="mb-0">To connect communities through exceptional event experiences.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-eye fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold">Our Vision</h5>
                                    <p class="mb-0">To be the leading platform for event discovery and community engagement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="about-image position-relative">
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=400&fit=crop&auto=format" 
                             alt="Our Mission" class="img-fluid rounded-3 shadow-lg">
                        <div class="position-absolute bottom-0 start-0 bg-primary text-white p-4 rounded-end">
                            <h4 class="mb-2">1500+ Events</h4>
                            <p class="mb-0">Successfully organized</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section-py bg-light-custom">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Meet Our Team</h2>
                <p class="section-subtitle">The passionate individuals behind Events Guide</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Team Member 1 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="team-card card h-100 shadow-sm border-0">
                        <div class="team-img-wrapper position-relative overflow-hidden">
                            <img src="https://img.freepik.com/premium-photo/woman-is-typing-keyboard-with-letters-e-screen_644690-91488.jpg" 
                                 class="team-img card-img-top" alt="joudy kassem">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-custom">Founder</span>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-1">Joudy Kassem</h5>
                            <p class="text-custom mb-3">CEO & Founder</p>
                            <p class="card-text text-muted">
                                With over 10 years of experience in event management, Joudy founded Events Guide to revolutionize how people discover local events.
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-card card h-100 shadow-sm border-0">
                        <div class="team-img-wrapper position-relative overflow-hidden">
                            <img src="https://tse3.mm.bing.net/th/id/OIP.U__RZfCzoTNnI-c-_R5aSQHaHa?cb=12&pid=ImgDet&w=187&h=187&c=7&dpr=1.3&o=7&rm=3" 
                                 class="team-img card-img-top" alt="Mayas skiker">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-custom">Marketing</span>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-1">Mayas skiker</h5>
                            <p class="text-custom mb-3">Marketing Director</p>
                            <p class="card-text text-muted">
                               creative marketing strategies to promote events and ensure maximum visibility and attendance.
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-card card h-100 shadow-sm border-0">
                        <div class="team-img-wrapper position-relative overflow-hidden">
                            <img src="https://tse4.mm.bing.net/th/id/OIP.N6KfFjrBUe2sLYn2ZcVrxgHaJQ?cb=12&pid=ImgDet&w=187&h=233&c=7&dpr=1.3&o=7&rm=3" 
                                 class="team-img card-img-top" alt="Michael Chen">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-custom">Technology</span>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-1">Mayas younis</h5>
                            <p class="text-custom mb-3">Technical Lead</p>
                            <p class="card-text text-muted">
                                Mayas younis oversees the technical development of our platform, ensuring a seamless experience for all users.
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                     <!-- Team Member 4 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-card card h-100 shadow-sm border-0">
                        <div class="team-img-wrapper position-relative overflow-hidden">
                            <img src="https://miro.medium.com/v2/resize:fit:2400/1*4Yt-lsvviaPBesH7D3NhRw@2x.jpeg" 
                                 class="team-img card-img-top" alt="Michael Chen">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-custom">Technology</span>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-1">Wassim</h5>
                            <p class="text-custom mb-3">Technical Lead</p>
                            <p class="card-text text-muted">
                                Wassim oversees the technical development of our platform, ensuring a seamless experience for all users.
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle me-1"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partners Section -->
            <div class="mt-5 pt-5" data-aos="fade-up">
                <div class="section-header text-center mb-5">
                    <h3 class="section-title">Our Partners</h3>
                    <p class="section-subtitle">We collaborate with leading organizations</p>
                </div>
                
                <div class="row align-items-center justify-content-center g-4">
                    <div class="col-lg-2 col-md-3 col-4 text-center" data-aos="zoom-in" data-aos-delay="100">
                        <div class="partner-logo bg-white p-4 rounded-3 shadow-sm">
                            <i class="fas fa-landmark fa-3x text-primary"></i>
                            <p class="mt-2 fw-bold mb-0">City Council</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-4 text-center" data-aos="zoom-in" data-aos-delay="200">
                        <div class="partner-logo bg-white p-4 rounded-3 shadow-sm">
                            <i class="fas fa-university fa-3x text-primary"></i>
                            <p class="mt-2 fw-bold mb-0">Local University</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-4 text-center" data-aos="zoom-in" data-aos-delay="300">
                        <div class="partner-logo bg-white p-4 rounded-3 shadow-sm">
                            <i class="fas fa-music fa-3x text-primary"></i>
                            <p class="mt-2 fw-bold mb-0">Arts Foundation</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-4 text-center" data-aos="zoom-in" data-aos-delay="400">
                        <div class="partner-logo bg-white p-4 rounded-3 shadow-sm">
                            <i class="fas fa-running fa-3x text-primary"></i>
                            <p class="mt-2 fw-bold mb-0">Sports Association</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Policies Section -->
    <section class="section-py">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Event Submission Policies</h2>
                <p class="section-subtitle">Guidelines for submitting events to our platform</p>
            </div>

            <div class="row g-4">
                <!-- Policy 1 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="policy-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="policy-icon mb-4">
                                <div class="icon-wrapper bg-primary rounded-circle mx-auto d-flex align-items-center justify-content-center">
                                    <i class="fas fa-check-circle fa-2x text-white"></i>
                                </div>
                            </div>
                            <h5 class="card-title fw-bold mb-3">Event Eligibility</h5>
                            <p class="card-text text-muted">
                                Events must be open to the public, occur within our service area, and comply with all local laws and regulations.
                            </p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Public accessibility</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Legal compliance</li>
                                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Appropriate content</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Policy 2 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="policy-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="policy-icon mb-4">
                                <div class="icon-wrapper bg-secondary rounded-circle mx-auto d-flex align-items-center justify-content-center">
                                    <i class="fas fa-calendar-alt fa-2x text-white"></i>
                                </div>
                            </div>
                            <h5 class="card-title fw-bold mb-3">Submission Guidelines</h5>
                            <p class="card-text text-muted">
                                Submit events at least 7 days in advance with complete information including date, time, location, and description.
                            </p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> 7-day advance notice</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Complete event details</li>
                                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> High-quality images</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Policy 3 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="policy-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="policy-icon mb-4">
                                <div class="icon-wrapper bg-success rounded-circle mx-auto d-flex align-items-center justify-content-center">
                                    <i class="fas fa-star fa-2x text-white"></i>
                                </div>
                            </div>
                            <h5 class="card-title fw-bold mb-3">Quality Standards</h5>
                            <p class="card-text text-muted">
                                We prioritize events that offer value to our community, with clear organization and professional presentation.
                            </p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Community value</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Professional presentation</li>
                                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Clear organization</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Policy Information -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto" data-aos="fade-up">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">Additional Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-custom">Review Process</h6>
                                    <p class="text-muted">
                                        All submitted events undergo a review process to ensure they meet our quality standards and community guidelines.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-custom">Approval Timeline</h6>
                                    <p class="text-muted">
                                        Events are typically approved within 24-48 hours of submission. You will receive notification once approved.
                                    </p>
                                </div>
                            </div>
                            <div class="text-center mt-4">
                                <a href="contact.php" class="btn btn-custom me-3">Contact Us for Questions</a>
                                <a href="events.php" class="btn btn-outline-custom">Submit an Event</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section-py bg-custom text-white">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold mb-2">5+</h2>
                        <p class="mb-0 fs-5">Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold mb-2">1500+</h2>
                        <p class="mb-0 fs-5">Events Hosted</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold mb-2">50+</h2>
                        <p class="mb-0 fs-5">Partner Organizations</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold mb-2">25K+</h2>
                        <p class="mb-0 fs-5">Happy Attendees</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-py bg-light-custom">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8" data-aos="fade-up">
                    <h2 class="section-title mb-4">Ready to Join Our Community?</h2>
                    <p class="section-subtitle mb-4">
                        Whether you want to attend events or submit your own, we're here to help you connect with your community.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="events.php" class="btn btn-custom btn-lg rounded-pill px-4">
                            Browse Events
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="contact.php" class="btn btn-outline-custom btn-lg rounded-pill px-4">
                            Contact Us
                            <i class="fas fa-envelope ms-2"></i>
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
    <script src="assets/js/about.js"></script>
    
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