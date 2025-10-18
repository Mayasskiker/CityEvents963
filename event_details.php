<?php
require_once 'db.php';
$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$event_res = $conn->query("SELECT * FROM events WHERE id=$id");
$event = $event_res->fetch_assoc();

// جلب الفعاليات ذات الصلة
$related = $conn->query("SELECT * FROM events WHERE category='{$event['category']}' AND id != $id LIMIT 3");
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
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
    <a class="navbar-brand" href="index.php">City Events Guide</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
    <button id="darkModeToggle" class="btn btn-outline-secondary btn-sm btn-dark-mode-toggle">
      <i class="fas fa-moon"></i> Dark Mode
    </button>
  </nav>

  <div class="container py-5" style="margin-top:80px;">

    <div class="container mt-4">
      <h2><?php echo $event['title']; ?></h2>
      <p><strong>التاريخ:</strong> <?php echo $event['event_date']; ?> |<strong>الوقت:</strong> <?php echo date("H:i", strtotime($event['event_time'])); ?>| <strong>المكان:</strong> <?php echo $event['location']; ?> | <strong>التصنيف:</strong> <?php echo $event['category']; ?></p>
      <div class="mb-3">
        <img src="assets/img/<?php echo $event['image']; ?>" class="img-fluid mb-2" alt="<?php echo $event['title']; ?>">
      </div>
      <p><?php echo nl2br($event['description']); ?></p>
      <button id="shareBtn" class="btn btn-info mb-3">شارك</button>

      <!-- مودال المشاركة -->
      <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="shareModalLabel">شارك عبر</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
              <a id="waShare" class="btn btn-success btn-sm w-100 mb-2" target="_blank">واتساب</a>
              <a id="fbShare" class="btn btn-primary btn-sm w-100 mb-2" target="_blank">فيسبوك</a>
              <a id="twShare" class="btn btn-info btn-sm w-100 mb-2" target="_blank">تويتر</a>
              <a id="liShare" class="btn btn-secondary btn-sm w-100" target="_blank">لينكدإن</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Related Events -->
      <h4>فعاليات ذات صلة</h4>
      <div class="row">
        <?php while ($rel = $related->fetch_assoc()): ?>
          <div class="col-md-4 mb-3">
            <div class="card h-100">
              <img src="assets/img/<?php echo $rel['image']; ?>" class="card-img-top" style="height:150px; object-fit:cover;">
              <div class="card-body">
                <h5 class="card-title"><?php echo $rel['title']; ?></h5>
                <a href="event_details.php?id=<?php echo $rel['id']; ?>" class="btn btn-primary btn-sm">التفاصيل</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
   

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