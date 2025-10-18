<?php
session_start();
session_unset(); // حذف جميع المتغيرات
session_destroy(); // إنهاء الجلسة
header("Location: ../index.php"); // إعادة التوجيه للصفحة الرئيسية
exit();
?>