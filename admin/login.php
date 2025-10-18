<?php
require_once '../db.php';
session_start();

$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error = '';
if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
  if ($res->num_rows > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";
  }
}
?>
<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <title>تسجيل دخول المشرف</title>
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

  <div class="container mt-5" style="max-width:400px;">
    <h3 class="mb-3">تسجيل دخول المشرف</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label>اسم المستخدم</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>كلمة المرور</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary">تسجيل الدخول</button>
    </form>
  </div>
</body>

</html>