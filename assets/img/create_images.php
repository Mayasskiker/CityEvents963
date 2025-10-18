<?php
// create_images.php - تحميل الصور الافتراضية
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo '<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تحميل الصور الافتراضية</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .card { border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px; }
        img { max-width: 200px; margin: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>🖼️ تحميل الصور الافتراضية</h1>';

// إنشاء مجلد الصور إذا لم يكن موجوداً
$img_folder = 'assets/img';
if (!is_dir($img_folder)) {
    if (mkdir($img_folder, 0755, true)) {
        echo '<p class="success">✅ تم إنشاء مجلد: ' . $img_folder . '</p>';
    } else {
        echo '<p class="error">❌ فشل في إنشاء مجلد الصور</p>';
        exit;
    }
} else {
    echo '<p class="success">📁 مجلد الصور موجود: ' . $img_folder . '</p>';
}

// روابط الصور الافتراضية من Unsplash
$default_images = [
    'music.jpg' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=300&fit=crop',
    'sports.jpg' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&h=300&fit=crop',
    'tech.jpg' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=300&fit=crop',
    'default.jpg' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400&h=300&fit=crop'
];

echo '<div class="card">
        <h3>📥 جاري تحميل الصور...</h3>';

$success_count = 0;
foreach ($default_images as $filename => $url) {
    $filepath = $img_folder . '/' . $filename;
    
    if (!file_exists($filepath)) {
        echo '<p>⏳ جاري تحميل: ' . $filename . ' ...</p>';
        
        // تحميل الصورة
        $image_data = @file_get_contents($url);
        
        if ($image_data && file_put_contents($filepath, $image_data)) {
            echo '<p class="success">✅ تم تحميل: ' . $filename . '</p>';
            echo '<img src="' . $filepath . '" alt="' . $filename . '">';
            $success_count++;
        } else {
            echo '<p class="error">❌ فشل في تحميل: ' . $filename . '</p>';
            
            // إنشاء صورة افتراضية بديلة
            $default_image = imagecreate(400, 300);
            $background = imagecolorallocate($default_image, 74, 115, 223); // لون أزرق
            $text_color = imagecolorallocate($default_image, 255, 255, 255);
            imagestring($default_image, 5, 150, 140, $filename, $text_color);
            imagejpeg($default_image, $filepath, 80);
            imagedestroy($default_image);
            
            echo '<p class="success">🔄 تم إنشاء صورة بديلة: ' . $filename . '</p>';
            $success_count++;
        }
    } else {
        echo '<p class="success">📸 الصورة موجودة: ' . $filename . '</p>';
        echo '<img src="' . $filepath . '" alt="' . $filename . '">';
        $success_count++;
    }
}

echo '</div>';

// تحديث قاعدة البيانات لاستخدام الصور الصحيحة
echo '<div class="card">
        <h3>🔄 تحديث قاعدة البيانات</h3>';

$host = "localhost";
$db = "city_events";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo '<p class="error">❌ فشل الاتصال بقاعدة البيانات</p>';
} else {
    // تحديث الصور للفعاليات الموجودة
    $update_queries = [
        "UPDATE events SET image = 'music.jpg' WHERE category = 'Music' AND image = 'music.jpg'",
        "UPDATE events SET image = 'sports.jpg' WHERE category = 'Sports' AND image = 'sports.jpg'",
        "UPDATE events SET image = 'tech.jpg' WHERE category = 'Technology' AND image = 'tech.jpg'",
        "UPDATE events SET image = 'default.jpg' WHERE image IS NULL OR image = ''"
    ];
    
    foreach ($update_queries as $query) {
        if ($conn->query($query)) {
            echo '<p class="success">✅ تم تحديث الصور في قاعدة البيانات</p>';
        }
    }
    
    // التحقق من البيانات بعد التحديث
    $events = $conn->query("SELECT id, title, category, image FROM events");
    echo '<p>📋 الفعاليات بعد التحديث:</p>';
    echo '<table border="1" cellpadding="5" cellspacing="0">
            <tr><th>ID</th><th>العنوان</th><th>التصنيف</th><th>الصورة</th><th>الحالة</th></tr>';
    
    while ($event = $events->fetch_assoc()) {
        $image_path = $img_folder . '/' . $event['image'];
        $image_exists = file_exists($image_path);
        
        echo '<tr>
                <td>' . $event['id'] . '</td>
                <td>' . $event['title'] . '</td>
                <td>' . $event['category'] . '</td>
                <td>' . $event['image'] . '</td>
                <td>' . ($image_exists ? '✅ موجودة' : '❌ مفقودة') . '</td>
              </tr>';
    }
    echo '</table>';
    
    $conn->close();
}

echo '</div>';

echo '<div class="card">
        <h3>🎯 الخطوات التالية</h3>
        <ol>
            <li>تم تحميل ' . $success_count . ' صورة بنجاح</li>
            <li>تم تحديث قاعدة البيانات لاستخدام الصور الصحيحة</li>
            <li>الآن يمكنك فتح الصفحة الرئيسية</li>
        </ol>
        <a href="index.php" style="background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 0;">
            🚀 فتح الصفحة الرئيسية
        </a>
        <br>
        <a href="debug.php" style="background: #17a2b8; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block;">
            🔍 فحص النتائج مرة أخرى
        </a>
    </div>';

echo '</body></html>';

echo '<div/>';