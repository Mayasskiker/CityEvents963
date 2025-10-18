-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS city_events CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE city_events;

-- جدول المشرفين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- مثال على مشرف: اسم المستخدم admin وكلمة المرور admin (يمكن تغييرها لاحقًا)
INSERT INTO users (username,password) VALUES ('admin','admin');

-- جدول الفعاليات
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg'
);

-- جدول الرسائل من صفحة Contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
