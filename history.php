<?php
    session_start();
    require_once './api/db_config.php';

    // 1. ตรวจสอบสถานะการ Login (ไม่ใช้ Header Redirect)
    $is_logged_in = isset($_SESSION['user_id']);
    $user_id = $is_logged_in ? $_SESSION['user_id'] : null;

    // 2. รับค่า id จาก URL
    $target_id = isset($_GET['id']) ? $_GET['id'] : '';

    // 3. ดึงรายชื่ออุปกรณ์ (เฉพาะเมื่อ Login แล้วเท่านั้น)
    $devices = [];
    if ($is_logged_in) {
        $sql = "SELECT * FROM device WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $devices[] = $row;
        }
    }

    // 4. ดึงข้อมูลประวัติ (เฉพาะเมื่อ Login และมีการเลือกอุปกรณ์)
    $history_data = [];
    if ($is_logged_in && $target_id) {
        $sql_hist = "SELECT *, DATE(created_at) as date_only, TIME(created_at) as time_only 
                    FROM history 
                    WHERE device_id = ? AND user_id = ? 
                    ORDER BY created_at DESC";
        $stmt_hist = $conn->prepare($sql_hist);
        $stmt_hist->bind_param("ii", $target_id, $user_id);
        $stmt_hist->execute();
        $res_hist = $stmt_hist->get_result();
        $history_data = $res_hist->fetch_all(MYSQLI_ASSOC);
    }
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
                <a href="#" onclick="handleBackNavigation(); return false;" class="back-arrow">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
            <div class="header-center">
                <div class="header-title">รายการข้อมูลย้อนหลัง</div>
            </div>
        </div>

        <div class="form-body">
            <?php if (!$is_logged_in): ?>
                <div class="auth-alert-container" style="text-align: center; padding: 60px 20px;">
                    <i class="fa-solid fa-user-slash" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                    <h3 style="color: #666; margin-bottom: 10px;">ไม่สามารถเข้าถึงข้อมูลได้</h3>
                    <p style="color: #999; margin-bottom: 30px;">กรุณาเข้าสู่ระบบเพื่อดูประวัติการฝึกของคุณ</p>
                    <a href="login.php" class="btn-green-outline" style="text-decoration: none; padding: 12px 35px; border: 2px solid #7a9172; color: #7a9172; border-radius: 25px; font-weight: bold;">
                        เข้าสู่ระบบ
                    </a>
                </div>
            <?php else: ?>
                <div class="filter-section">
                    <label for="device_select"><i class="fa-solid fa-microchip"></i> เลือกอุปกรณ์:</label>
                    <select id="device_select" class="modern-select">
                        <option value="">-- เลือกอุปกรณ์ --</option>
                        <?php foreach ($devices as $dev): ?>
                            <option value="<?php echo $dev['device_id']; ?>" 
                                <?php echo ($dev['device_id'] == $target_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dev['device_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="history-container" class="history-list">
                    <?php if (empty($history_data)): ?>
                        <p style="text-align:center; padding:20px; color:#666;">
                            <?php echo $target_id ? 'ไม่พบข้อมูลประวัติสำหรับอุปกรณ์นี้' : 'กรุณาเลือกอุปกรณ์เพื่อดูข้อมูล'; ?>
                        </p>
                    <?php else: ?>
                        <?php foreach ($history_data as $row): ?>
                            <div class="history-card">
                                <div class="card-header">
                                    <span><i class="fa-regular fa-calendar-days"></i> <?php echo $row['date_only']; ?></span>
                                    <span><i class="fa-regular fa-clock"></i> <?php echo substr($row['time_only'], 0, 5); ?></span>
                                </div>
                                <div class="card-content">
                                    <div class="data-item">
                                        <p>จำนวนครั้ง</p>
                                        <span class="value"><?php echo $row['count']; ?></span>
                                    </div>
                                    <div class="data-item">
                                        <p>ความแม่นยำ</p>
                                        <span class="value"><?php echo $row['accuracy']; ?></span>
                                    </div>
                                    <div class="data-item">
                                        <p>ระยะเวลา</p>
                                        <span class="value"><?php echo $row['duration']; ?> min</span>
                                    </div>
                                    <div class="data-item">
                                        <p>ความเร็วเฉลี่ย</p>
                                        <span class="value"><?php echo $row['speed']; ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function handleBackNavigation() {
            const referrer = document.referrer;
            if (referrer && !referrer.includes('history.php')) {
                window.location.href = referrer;
            } else {
                window.location.href = 'menu.php';
            }
        }

        const deviceSelect = document.getElementById('device_select');
        if (deviceSelect) {
            deviceSelect.addEventListener('change', function() {
                if (this.value !== "") {
                    window.location.href = 'history.php?id=' + this.value;
                }
            });
        }
    </script>
</body>
</html>