<?php
session_start();
require_once './api/db_config.php'; // ตรวจสอบว่าในนี้ใช้ mysqli_connect

$is_logged_in = isset($_SESSION['user_id']);
$devices = [];

if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $fullname = $_SESSION['fullname'];
    
    // เปลี่ยนจาก fetchAll() เป็นรูปแบบ MySQLi
    $sql = "SELECT * FROM device WHERE user_id = ?"; // ใช้ชื่อตาราง 'device' ตามรูป image_10dc9a.png
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $devices[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เมนูหลัก</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">
</head>
<body>

    <div class="login-container menu-page">
        <div class="header">
            <div class="header-left">
                <div class="logo-circle">
                    <img src="./img/gloves.png" alt="Logo" style="width: 50%;">
                </div>
                <span>เมนูหลัก</span>
            </div>

            <div class="header-right">
                <?php if ($is_logged_in): ?>
                    <div class="user-profile">
                        <img src="./img/profile.png" alt="Profile Picture" class="profile-pic">
                        <span class="welcome-text">สวัสดี, <strong><?php echo $fullname; ?></strong></span>
                        <a href="./api/logout.php" class="logout-icon" title="ออกจากระบบ">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.php" class="btn btn-white">เข้าสู่ระบบ</a>
                        <a href="register.php" class="btn btn-green">สมัครสมาชิก</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="menu-grid">
            <a href="history.php" class="menu-card">
                <img src="./img/folder.png" alt="icon" class="menu-icon">
                <span>ข้อมูลเซ็นเซอร์ย้อนหลัง</span>
            </a>
            <a href="register_device.php" class="menu-card">
                <img src="./img/edit.png" alt="icon" class="menu-icon">
                <span>ลงทะเบียนอุปกรณ์</span>
            </a>
            <a href="statistics.php" class="menu-card">
                <img src="./img/chart.png" alt="icon" class="menu-icon">
                <span>สถิตรวม</span>
            </a>
        </div>

        <?php if ($is_logged_in && count($devices) > 0): ?>
            <div class="device-list-section" style="padding: 0 30px 30px 30px;">
                <h3 style="margin-bottom: 15px; color: var(--text-main); font-size: 18px; padding-left: 10px;">
                    <i class="fa-solid fa-layer-group" style="margin-right: 8px; color: var(--primary-color);"></i> อุปกรณ์ที่ลงทะเบียนแล้ว
                </h3>
                <div class="device-buttons-container" style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($devices as $device): ?>
                        <a href="sensor_data.php?device_id=<?php echo $device['device_id']; ?>" class="device-long-btn">
                            <div class="btn-content">
                                <div class="device-icon-small">
                                    <i class="fa-solid fa-microchip"></i>
                                </div>
                                <span><?php echo htmlspecialchars($device['device_name']); ?></span>
                            </div>
                            <div class="btn-arrow">
                                <i class="fa-solid fa-chevron-right"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>