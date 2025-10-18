<?php
require_once 'db.php';

// عرف المتغيرات قبل استخدامها
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// استعلام البحث الحالي
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$event_date = isset($_GET['event_date']) ? $_GET['event_date'] : '';

$query = "SELECT * FROM events WHERE 1=1";

if ($search != '') {
    $query .= " AND title LIKE '%$search%'";
}
if ($category != '') {
    $query .= " AND category LIKE '%$category%'";
}
if ($event_date != '') {
    $query .= " AND event_date = '$event_date'";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Events Guide</title>

    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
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
                <li class="nav-item"><a class="nav-link active fw-medium" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="about.php">About</a></li>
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
<section class="bg-custom text-white text-center py-5 mb-4">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">Explore All Events</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">
            Find exciting events happening around your city — from music and sports to art and technology!
        </p>
    </div>
</section>

<!-- Search and Filter Bar -->

<div class="container mb-5">
    <form class="row g-3" method="GET" data-aos="fade-up">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by name or description"
                value="<?php echo htmlspecialchars($search_query); ?>">
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($date_filter); ?>">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <option value="Music" <?php if ($category_filter == 'Music') echo 'selected'; ?>>Music</option>
                <option value="Sports" <?php if ($category_filter == 'Sports') echo 'selected'; ?>>Sports</option>
                <option value="Art" <?php if ($category_filter == 'Art') echo 'selected'; ?>>Art</option>
                <option value="Technology" <?php if ($category_filter == 'Technology') echo 'selected'; ?>>Technology</option>
                <option value="Food" <?php if ($category_filter == 'Food') echo 'selected'; ?>>Food</option>
                <option value="Family" <?php if ($category_filter == 'Family') echo 'selected'; ?>>Family</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-custom"><i class="fas fa-search me-1"></i> Filter</button>
        </div>
    </form>
</div>

<!-- Events List -->
<div class="container mt-4">
    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <img src="assets/img/<?php echo $row['image']; ?>" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['title']; ?></h5>
                        <p class="card-text"><?php echo mb_strimwidth($row['description'], 0, 100, '...'); ?></p>
                        <p><span class="badge bg-secondary"><?php echo $row['category']; ?></span> | <?php echo $row['event_date']; ?></p>
                        <a href="event_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">تفاصيل</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<!-- Footer (keep as is) -->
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
</script>
</body>

</html>

</body>

</html>