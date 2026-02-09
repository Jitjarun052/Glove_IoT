<?php
$host = "localhost";
$username = "root"; // ตามมาตรฐาน XAMPP
$password = "";     // ตามมาตรฐาน XAMPP (ถ้าไม่ได้ตั้งไว้ให้ว่าง)
$dbname = "glove_db"; // เปลี่ยนเป็นชื่อที่คุณตั้งใน phpMyAdmin

// สร้างการเชื่อมต่อ
$conn = new mysqli($host, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่าภาษาไทยให้รองรับ fullname
$conn->set_charset("utf8mb4");
?>