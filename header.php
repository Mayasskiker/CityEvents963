<?php
require_once 'db.php';
session_start(); // مهم لتعرف إذا المشرف سجل الدخول
echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>City Events</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="index.php">City Events</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>';

// إذا سجل المشرف الدخول أظهر زر لوحة التحكم
if (isset($_SESSION['admin'])) {
  echo '<li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2" href="admin/dashboard.php">Admin Panel</a></li>';
}

echo '  </ul>
    </div>
  </div>
</nav>

<!-- زر Dark Mode -->
<button id="darkModeBtn" class="btn btn-secondary btn-dark-mode">Dark Mode</button>

<!-- زر Scroll to Top عائم -->
<button id="scrollTopBtn" class="btn btn-primary">↑ Top</button>';
