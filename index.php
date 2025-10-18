<?php
require_once 'db.php';
// الاتصال بقاعدة البيانات
$host = "localhost";
$db = "city_events";
$user = "root";
$pass = ""; // ضع كلمة المرور إذا موجودة

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// جلب الفعاليات البارزة لهذا الأسبوع
$featured_events = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");

// جلب أحدث الفعاليات
$latest_events = $conn->query("SELECT * FROM events ORDER BY event_date DESC LIMIT 6");
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Events - Discover Amazing Events</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

  
<body class="ltr">
    <!-- Enhanced Header with Hero Section -->
    <header class="hero-header">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                    <div class="logo-icon rounded-circle d-flex align-items-center justify-content-center me-2">
                        <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                    <span>City Events</span>
                </a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link fw-medium active" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link fw-medium" href="events.php">Events</a></li>
                        <li class="nav-item"><a class="nav-link fw-medium" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link fw-medium" href="contact.php">Contact</a></li>
                    </ul>
                    
                    <div class="d-flex align-items-center ms-3">
                        <!-- Dark Mode Toggle -->
                        <button class="btn btn-outline-light me-3 border-0" id="darkModeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                        
                        <!-- Admin Panel -->
                        <a href="admin/login.php" class="btn btn-primary rounded-pill px-3">
                            <i class="fas fa-cog me-1"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Content -->
        <div class="hero-content">
            <div class="container">
                <div class="row align-items-center min-vh-100">
                    <div class="col-lg-8 mx-auto text-center text-white" data-aos="fade-up">
                        <h1 class="hero-title display-3 fw-bold mb-4">
                            Discover Amazing 
                            <span class="text-highlight">Events</span> 
                            in Your City
                        </h1>
                        <p class="hero-subtitle lead mb-5">
                            From concerts and cultural festivals to sports and family activities. 
                            Find the perfect event that matches your interests and create unforgettable memories.
                        </p>
                        <div class="hero-buttons">
                            <a href="#featured-events" class="btn btn-primary btn-lg rounded-pill px-5 me-3">
                                <i class="fas fa-calendar me-2"></i>Explore Events
                            </a>
                            <a href="events.php" class="btn btn-outline-light btn-lg rounded-pill px-5">
                                <i class="fas fa-search me-2"></i>Browse All
                            </a>
                        </div>
                        
                        <!-- Stats -->
                        <div class="hero-stats mt-5 pt-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="row g-4">
                                <div class="col-md-3 col-6">
                                    <div class="stat-item">
                                        <h3 class="stat-number">250+</h3>
                                        <p class="stat-label">Events Monthly</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-item">
                                        <h3 class="stat-number">50+</h3>
                                        <p class="stat-label">Categories</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-item">
                                        <h3 class="stat-number">15K+</h3>
                                        <p class="stat-label">Happy Visitors</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-item">
                                        <h3 class="stat-number">24/7</h3>
                                        <p class="stat-label">Support</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="scroll-indicator">
            <a href="#featured-events" class="scroll-link">
                <span class="scroll-text">Explore Events</span>
                <div class="scroll-arrow">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </a>
        </div>

        <!-- Background Overlay -->
        <div class="hero-overlay"></div>
        
        <!-- Background Image -->
        <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')"></div>
    </header>

    <main>
        <!-- Featured Events Slider -->
        <section id="featured-events" class="featured-events py-5">
            <div class="container">
                <h2 class="section-title text-center mb-5">Featured Events This Week</h2>
                <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-3">
                        <?php 
                        $active = 'active';
                        $counter = 0;
                        if ($featured_events->num_rows > 0):
                            while ($event = $featured_events->fetch_assoc()): 
                        ?>
                            <div class="carousel-item <?php echo $active; ?>">
                                <div class="row align-items-center bg-light p-4 rounded-3">
                                    <div class="col-md-6">
                                        <img src="assets/img/<?php echo $event['image']; ?>" class="img-fluid rounded-3" alt="<?php echo $event['title']; ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="event-info p-3">
                                            <span class="badge bg-primary mb-2"><?php echo $event['category']; ?></span>
                                            <h3 class="fw-bold"><?php echo $event['title']; ?></h3>
                                            <p class="text-muted"><?php echo substr($event['description'], 0, 150); ?>...</p>
                                            <div class="event-meta mb-3">
                                                <p class="mb-1"><i class="fas fa-calendar me-2"></i><?php echo date('F j, Y', strtotime($event['event_date'])); ?></p>
                                                <p class="mb-1"><i class="fas fa-clock me-2"></i><?php echo date("H:i", strtotime($event['event_time'])); ?></p>
                                                <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i><?php echo $event['location']; ?></p>
                                            </div>
                                            <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            $active = '';
                            $counter++;
                            endwhile; 
                        else:
                        ?>
                            <div class="carousel-item active">
                                <div class="text-center py-5">
                                    <h3>No Featured Events This Week</h3>
                                    <p>Check back later for upcoming events!</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($counter > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="categories-section py-5 bg-light">
            <div class="container">
                <h2 class="section-title text-center mb-5">Quick Categories</h2>
                <div class="row g-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="category-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                            <div class="category-icon mb-3">
                                <i class="fas fa-theater-masks fa-3x text-primary"></i>
                            </div>
                            <h4 class="fw-bold">Culture</h4>
                            <p class="text-muted">Theater, exhibitions, and cultural festivals</p>
                            <a href="events.php?category=culture" class="btn btn-outline-primary">Explore</a>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="category-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                            <div class="category-icon mb-3">
                                <i class="fas fa-running fa-3x text-success"></i>
                            </div>
                            <h4 class="fw-bold">Sports</h4>
                            <p class="text-muted">Games, tournaments and fitness events</p>
                            <a href="events.php?category=sports" class="btn btn-outline-success">Explore</a>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="category-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                            <div class="category-icon mb-3">
                                <i class="fas fa-music fa-3x text-warning"></i>
                            </div>
                            <h4 class="fw-bold">Music</h4>
                            <p class="text-muted">Concerts, festivals and live performances</p>
                            <a href="events.php?category=music" class="btn btn-outline-warning">Explore</a>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="category-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                            <div class="category-icon mb-3">
                                <i class="fas fa-users fa-3x text-info"></i>
                            </div>
                            <h4 class="fw-bold">Family</h4>
                            <p class="text-muted">Events suitable for the whole family</p>
                            <a href="events.php?category=family" class="btn btn-outline-info">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest Events -->
        <section class="latest-events py-5">
            <div class="container">
                <h2 class="section-title text-center mb-5">Latest Events</h2>
                <div class="row g-4">
                    <?php 
                    if ($latest_events->num_rows > 0):
                        while ($event = $latest_events->fetch_assoc()): 
                    ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="event-card card h-100 shadow-sm border-0">
                                <div class="card-img-wrapper position-relative">
                                    <img src="assets/img/<?php echo $event['image']; ?>" class="card-img-top" alt="<?php echo $event['title']; ?>">
                                    <div class="card-badge position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-primary"><?php echo $event['category']; ?></span>
                                    </div>
                                    <div class="card-date position-absolute bottom-0 start-0 m-3">
                                        <div class="date-box bg-primary text-white text-center p-2 rounded-2">
                                            <div class="date-day fw-bold"><?php echo date('d', strtotime($event['event_date'])); ?></div>
                                            <div class="date-month"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?php echo $event['title']; ?></h5>
                                    <p class="card-text text-muted"><?php echo substr($event['description'], 0, 100); ?>...</p>
                                    <div class="event-meta mb-3">
                                        <p class="mb-1 small"><i class="fas fa-clock me-1"></i><?php echo $event['event_time']; ?></p>
                                        <p class="mb-1 small"><i class="fas fa-map-marker-alt me-1"></i><?php echo $event['location']; ?></p>
                                    </div>
                                    <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn btn-primary w-100">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                        <div class="col-12 text-center py-5">
                            <h3>No Events Available</h3>
                            <p class="text-muted">Check back later for new events!</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-5">
                    <a href="events.php" class="btn btn-outline-primary btn-lg">View All Events</a>
                </div>
            </div>
        </section>
    </main>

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
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Smooth scroll for navigation links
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
</body>
</html>