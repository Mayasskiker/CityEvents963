<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");

require_once '../db.php';

$error = '';
$success = '';

if (isset($_POST['submit'])) {
  $title = $conn->real_escape_string($_POST['title']);
  $description = $conn->real_escape_string($_POST['description']);
  $category = $conn->real_escape_string($_POST['category']); // نصي الآن
  $location = $conn->real_escape_string($_POST['location']);
  $event_date = $_POST['event_date'];
  $event_time = isset($_POST['event_time']) ? $_POST['event_time'] : null;

  // رفع الصورة
  if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $img_name = time() . '_' . $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, '../assets/img/' . $img_name);
  } else {
    $img_name = 'default.jpg';
  }

  $conn->query("INSERT INTO events(title,description,category,location,event_date,event_time,image) VALUES('$title','$description','$category','$location','$event_date','$event_time','$img_name')");
  $success = "تم إضافة الفعالية بنجاح!";
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <title>إضافة فعالية</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
  <div class="container mt-4">
    <h3>إضافة فعالية جديدة</h3>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label>العنوان</label>
        <input type="text" name="title" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control" rows="5" required></textarea>
      </div>

      <div class="mb-3">
        <label>التصنيف</label>
        <input type="text" name="category" class="form-control" placeholder="اكتب نوع التصنيف" required>
      </div>

      <div class="mb-3">
        <label>المكان</label>
        <input type="text" name="location" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>التاريخ</label>
        <input type="date" name="event_date" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>الوقت</label>
        <input type="time" name="event_time" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>الصورة</label>
        <input type="file" name="image" class="form-control">
      </div>

      <button type="submit" name="submit" class="btn btn-success">إضافة</button>
      <a href="dashboard.php" class="btn btn-secondary">عودة</a>
    </form>
  </div>
</body>

</html>