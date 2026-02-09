<?php
session_start();
require_once 'db_config.php'; // เรียกไฟล์เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // ดึงข้อมูลผู้ใช้จากตาราง user_db
    $sql = "SELECT user_id, fullname, password FROM user WHERE email = '$email'";
    $result = $conn->query($sql);
    // echo $result;

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // ตรวจสอบรหัสผ่าน (ถ้าใน DB เก็บแบบธรรมดาใช้ $password == $user['password'])
        // แต่แนะนำให้ใช้ password_hash ตอนสมัคร และ password_verify ตอน login เพื่อความปลอดภัย
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            
            header("Location: ../menu.php"); // Login สำเร็จไปหน้าเมนู
            exit();
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location='../login.php';</script>";
        }
    } else {
        echo "<script>alert('ไม่พบอีเมลนี้ในระบบ'); window.location='../login.php';</script>";
    }
}
?>