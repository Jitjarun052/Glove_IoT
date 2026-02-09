<?php
session_start(); // เริ่มใช้งาน Session เพื่อตรวจสอบข้อมูลผู้ใช้

// ตรวจสอบว่ามีข้อมูล user_id ใน Session หรือไม่
if (!isset($_SESSION['user_id'])) {
    // ถ้าไม่มี ให้แจ้งเตือนและส่งกลับไปหน้า Login ทันที
    echo "<script>
        alert('กรุณาเข้าสู่ระบบก่อนใช้งาน');
        window.location.href = '../login.php';
    </script>";
    exit(); // หยุดการทำงานของสคริปต์ที่เหลือ
}

session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $device_name = $_POST['device_name'];
    $serial_number = $_POST['serial_number'];

    // ใช้ bind_param สำหรับ MySQLi
    $stmt = $conn->prepare("INSERT INTO device ( device_name, serial_number,user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $device_name, $serial_number, $user_id);
    
    if ($stmt->execute()) {
        echo "<script>
            alert('ลงทะเบียนอุปกรณ์เรียบร้อยแล้ว');
            window.location.href = '../menu.php';
        </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>