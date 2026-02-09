<?php
require_once 'db_config.php'; // เรียกไฟล์เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าและป้องกัน SQL Injection
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. ตรวจสอบว่ามีอีเมลนี้ในระบบหรือยัง
    $check_email = "SELECT email FROM user WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        echo "<script>alert('อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้ชื่ออื่น'); window.history.back();</script>";
    } else {
        // 2. บันทึกข้อมูลลงในตาราง user
        // หมายเหตุ: id จะรันให้อัตโนมัติเพราะเราตั้งเป็น A_I ไว้แล้ว
        $sql = "INSERT INTO user (fullname, phone, email, password) 
                VALUES ('$fullname', '$phone', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('สมัครสมาชิกสำเร็จ!');
                    window.location.href = '../login.php';
                  </script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
$conn->close();
?>