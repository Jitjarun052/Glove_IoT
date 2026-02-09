<?php
session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $device_id = $_POST['device_id'];
    $count = $_POST['count'];
    $accuracy = $_POST['accuracy'];
    $duration = $_POST['duration']; // ส่งมาเป็นนาที
    $speed = $_POST['speed'];

    // บันทึกลงตาราง history (ถ้ายังไม่มีตารางนี้ อย่าลืมสร้างนะครับ)
    $sql = "INSERT INTO history (user_id, device_id, count, accuracy, duration, speed, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiisds", $user_id, $device_id, $count, $accuracy, $duration, $speed);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
}
?>