<?php
require_once '../db.php';
session_start();

if (!isset($_SESSION['admin'])) header("Location: login.php");

$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم المشرف</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light" id="mainNavbar">
    <div class="container">
      <a class="navbar-brand" href="index.php">دليل فعاليات المدينة</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="../index.php">الرئيسية</a></li>
          <li class="nav-item"><a class="nav-link" href="../events.php">الفعاليات</a></li>
          <li class="nav-item"><a class="nav-link" href="../about.php">عن الدليل</a></li>
          <li class="nav-item"><a class="nav-link" href="../contact.php">اتصل بنا</a></li>
          <!-- زر لوحة التحكم -->
          <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-2" href="admin/login.php">لوحة التحكم</a></li>
          <!-- زر Dark Mode -->
          <li class="nav-item">
            <button id="darkModeBtn" class="btn btn-dark ms-2">🌙</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container mt-4">
    <h3>لوحة التحكم</h3>
    <a href="add_event.php" class="btn btn-success mb-3">إضافة فعالية جديدة</a>
    <a href="logout.php" class="btn btn-danger mb-3 float-end">تسجيل الخروج</a>
    <table class="table table-bordered">
      <tr>
        <th>#</th>
        <th>العنوان</th>
        <th>التاريخ</th>
        <th>المكان</th>
        <th>التصنيف</th>
        <th>الوقت</th>
        <th>الإجراءات</th>
      </tr>
      <?php while ($event = $events->fetch_assoc()): ?>
        <tr>
          <td><?php echo $event['id']; ?></td>
          <td><?php echo $event['title']; ?></td>
          <td><?php echo $event['event_date']; ?></td>
          <td><?php echo $event['location']; ?></td>
          <td><?php echo $event['category']; ?></td>
          <td><?php echo $event['event_time']; ?></td>

          <td>
            <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-warning btn-sm">تعديل</a>
            <a href="dashboard.php?delete=<?php echo $event['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
          </td>
        </tr>
      <?php endwhile; ?>

      <?php
      // الحذف
      if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $conn->query("DELETE FROM events WHERE id=$id");
        header("Location: dashboard.php");
        exit;
      }
      ?>
    </table>
  </div>
</body>

</html>