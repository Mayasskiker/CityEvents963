<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");

require_once '../db.php';

$id = intval($_GET['id']);
$event_res = $conn->query("SELECT * FROM events WHERE id=$id");
if ($event_res->num_rows == 0) {
  die("الفعالية غير موجودة");
}
$event = $event_res->fetch_assoc();

$success = '';
$error = '';

if (isset($_POST['submit'])) {
  $title = $conn->real_escape_string($_POST['title']);
  $description = $conn->real_escape_string($_POST['description']);
  $category = $conn->real_escape_string($_POST['category']); // نصي الآن
  $location = $conn->real_escape_string($_POST['location']);
  $event_date = $_POST['event_date'];
  $event_time = $_POST['event_time'];

  // رفع صورة جديدة إذا اختارها المشرف
  if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $img_name = time() . '_' . $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, '../assets/img/' . $img_name);
  } else {
    $img_name = $event['image']; // الاحتفاظ بالصورة القديمة
  }

  $conn->query("UPDATE events SET title='$title', description='$description', category='$category', location='$location', event_date='$event_date',event_time='$event_time', image='$img_name' WHERE id=$id");
  $success = "تم تعديل الفعالية بنجاح!";
  $event = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc(); // تحديث البيانات بعد التعديل
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <title>تعديل فعالية</title>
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
    <h3>تعديل فعالية</h3>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label>العنوان</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
      </div>

      <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($event['description']); ?></textarea>
      </div>

      <div class="mb-3">
        <label>التصنيف</label>
        <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($event['category']); ?>" required>
      </div>

      <div class="mb-3">
        <label>المكان</label>
        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($event['location']); ?>" required>
      </div>

      <div class="mb-3">
        <label>التاريخ</label>
        <input type="date" name="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
      </div>
      <div class="mb-3">
        <label>الوقت</label>
        <input type="time" name="event_time" class="form-control" value="<?php echo $event['event_date']; ?>" required>
      </div>
      <div class="mb-3">
        <label>الصورة الحالية</label><br>
        <img src="../assets/img/<?php echo $event['image']; ?>" width="150">
      </div>

      <div class="mb-3">
        <label>تغيير الصورة</label>
        <input type="file" name="image" class="form-control">
      </div>

      <button type="submit" name="submit" class="btn btn-success">حفظ التعديلات</button>
      <a href="dashboard.php" class="btn btn-secondary">عودة</a>
    </form>
  </div>
</body>

</html>