<?php
    session_start();
    require_once './api/db_config.php';

    // ตรวจสอบว่า Login หรือยัง
    if (! isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
    }

    $user_id       = $_SESSION['user_id'];
    $device_filter = isset($_GET['device']) ? $_GET['device'] : '';

    // Query ดึงข้อมูลประวัติ (สมมติว่าสร้างตาราง rehab_history ตามที่แนะนำ)
    $sql = "SELECT * FROM rehab_history WHERE user_id = '$user_id'";
    if ($device_filter != '') {
    $sql .= " AND device_name = '$device_filter'";
    }
    $sql    .= " ORDER BY created_at DESC";
    $result  = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการข้อมูลย้อนหลัง</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">
</head>
<body>

    <div class="login-container history-page">
        <div class="header">
            <div class="header-left">
                <a href="menu.php" class="back-arrow"><i class="fa-solid fa-arrow-left"></i></a>
            </div>

            <div class="header-center">
                <div class="header-title">รายการข้อมูลย้อนหลัง</div>
            </div>

            <div class="header-right">
                <a href="logout.php" class="logout-icon">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>

        <div class="form-body">
            <div class="filter-section">
                <label for="device_select"><i class="fa-solid fa-microchip"></i> เลือกอุปกรณ์:</label>
                <select id="device_select" class="modern-select">
                    <option value="a1">Arm A1</option>
                    <option value="a2">Arm A2</option>
                    <option value="g1">Glove G1</option>
                </select>
            </div>

            <div class="history-list">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="history-card">
                            <div class="card-header">
                                <span><i class="fa-regular fa-calendar-days"></i> <?php echo date('Y-d-m', strtotime($row['created_at'])); ?></span>
                                <span><i class="fa-regular fa-clock"></i> <?php echo date('H:i', strtotime($row['created_at'])); ?></span>
                            </div>
                            <div class="card-content">
                                <div class="data-item">
                                    <p>จำนวนครั้ง</p>
                                    <span class="value"><?php echo $row['count']; ?></span>
                                </div>
                                <div class="data-item">
                                    <p>ความแม่นยำ</p>
                                    <span class="value"><?php echo $row['accuracy']; ?> %</span>
                                </div>
                                <div class="data-item">
                                    <p>ระยะเวลา</p>
                                    <span class="value"><?php echo $row['duration']; ?> min</span>
                                </div>
                                <div class="data-item">
                                    <p>ความเร็วเฉลี่ย</p>
                                    <span class="value"><?php echo $row['avg_speed']; ?> s</span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align:center; color:#888;">ไม่พบข้อมูลประวัติการฟื้นฟู</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
