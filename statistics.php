
<?php
    session_start();
    require_once './api/db_config.php';

    // 1. ตรวจสอบสถานะการ Login (ไม่ใช้ Header Redirect)
    $is_logged_in = isset($_SESSION['user_id']);
    $user_id = $is_logged_in ? $_SESSION['user_id'] : null;

    // 2. รับค่า id จาก URL เพื่อระบุเครื่องที่เลือก
    $device_id = isset($_GET['id']) ? $_GET['id'] : 'all';

    // 3. เตรียมข้อมูล (เฉพาะเมื่อ Login แล้วเท่านั้น)
    $devices = [];
    if ($is_logged_in) {
        // ดึงไฟล์จัดการสถิติจริง
        require_once './api/get_stats.php'; 

        // ดึงรายชื่ออุปกรณ์สำหรับ Dropdown
        $sql_dev = "SELECT * FROM device WHERE user_id = ?";
        $stmt_dev = $conn->prepare($sql_dev);
        $stmt_dev->bind_param("i", $user_id);
        $stmt_dev->execute();
        $devices = $stmt_dev->get_result()->fetch_all(MYSQLI_ASSOC);
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สถิติรวม</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">
</head>
<body>

    <div class="login-container stats-page">
        <div class="header">
            <div class="header-left">
                <a href="#" onclick="handleBackNavigation(); return false;" class="back-arrow">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
            <div class="header-center">
                <div class="header-title">สถิติรวม</div>
            </div>
        </div>

        <div class="form-body">
            <?php if (!$is_logged_in): ?>
                <div class="auth-alert-container" style="text-align: center; padding: 80px 20px;">
                    <i class="fa-solid fa-chart-line" style="font-size: 4rem; color: #eee; margin-bottom: 20px;"></i>
                    <h3 style="color: #666; margin-bottom: 10px;">กรุณาเข้าสู่ระบบ</h3>
                    <p style="color: #999; margin-bottom: 30px;">เพื่อวิเคราะห์สมรรถภาพและดูสถิติการฝึกของคุณ</p>
                    <a href="login.php" class="btn-green-outline" style="text-decoration: none; padding: 12px 35px; border: 2px solid #7a9172; color: #7a9172; border-radius: 25px; font-weight: bold;">
                        เข้าสู่ระบบทันที
                    </a>
                </div>
            <?php else: ?>
                <div class="filter-section">
                    <label for="device_select"><i class="fa-solid fa-microchip"></i> เลือกเครื่อง:</label>
                    <select id="device_select" class="modern-select">
                        <option value="all" <?php echo ($device_id == 'all') ? 'selected' : ''; ?>>ทั้งหมด (รวมทุกเครื่อง)</option>
                        <?php foreach ($devices as $dev): ?>
                            <option value="<?php echo $dev['device_id']; ?>" 
                                <?php echo ($dev['device_id'] == $device_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dev['device_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="stats-summary-grid">
                    <div class="summary-card">
                        <p>จำนวนครั้งที่ทำ</p>
                        <span class="highlight-val"><?php echo number_format($summary['total_count'] ?? 0); ?></span>
                    </div>
                    <div class="summary-card">
                        <p>จำนวนวันที่ทำ</p>
                        <span class="highlight-val highlight-green"><?php echo ($summary['total_days'] ?? 0); ?> วัน</span>
                    </div>
                    <div class="summary-card">
                        <p>จำนวนเวลาที่ทำ</p>
                        <span class="highlight-val highlight-green"><?php echo ($summary['total_time'] ?? 0); ?> min</span>
                    </div>
                </div>

                <div class="charts-container">
                    <div class="chart-box"><h3>จำนวนครั้งที่ทำในแต่ละวัน</h3><canvas id="dailyRepChart"></canvas></div>
                    <div class="chart-box"><h3>จำนวนครั้งที่ทำในแต่ละเดือน</h3><canvas id="monthlyRepChart"></canvas></div>
                    <div class="chart-box"><h3>จำนวนเวลาที่ทำในแต่ละวัน</h3><canvas id="dailyTimeChart"></canvas></div>
                    <div class="chart-box"><h3>จำนวนเวลาที่ทำในแต่ละเดือน</h3><canvas id="monthlyTimeChart"></canvas></div>
                    <div class="chart-box"><h3>วิเคราะห์สมรรถภาพรวม</h3><canvas id="radarChart"></canvas></div>
                    <div class="chart-box"><h3>ความคืบหน้าของเป้าหมายวันนี้</h3><canvas id="doughnutChart"></canvas></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // ฟังก์ชันจัดการการย้อนกลับ (Referrer Check)
        function handleBackNavigation() {
            const referrer = document.referrer;
            if (referrer && !referrer.includes('statistics.php')) {
                window.location.href = referrer;
            } else {
                window.location.href = 'menu.php';
            }
        }

        <?php if ($is_logged_in): ?>
            // ดึงข้อมูลจริงจาก PHP (ส่วนนี้จะทำงานเฉพาะเมื่อ Login)
            const dbData = {
                dailyLabels: <?php echo json_encode($daily_labels); ?>,
                dailyCounts: <?php echo json_encode($daily_counts); ?>,
                dailyTimes: <?php echo json_encode($daily_times); ?>,
                monthlyLabels: <?php echo json_encode($monthly_labels); ?>,
                monthlyCounts: <?php echo json_encode($monthly_counts); ?>,
                monthlyTimes: <?php echo json_encode($monthly_times); ?>,
                radar: <?php echo json_encode($radar_data); ?>
            };
        

        window.onload = function() {
            // --- กราฟจำนวนครั้ง/เวลา รายวัน (พล็อตคู่กันหรือแยกตาม Canvas ID) ---
            new Chart(document.getElementById('dailyRepChart'), {
                type: 'line',
                data: { labels: dbData.dailyLabels, datasets: [{ label: 'จำนวนครั้ง', data: dbData.dailyCounts, borderColor: '#7a9172', fill: true }] }
            });

            new Chart(document.getElementById('dailyTimeChart'), {
                type: 'line',
                data: { labels: dbData.dailyLabels, datasets: [{ label: 'นาที', data: dbData.dailyTimes, borderColor: '#4CAF50' }] }
            });

            // --- กราฟจำนวนครั้ง/เวลา รายเดือน (Bar Chart) ---
            new Chart(document.getElementById('monthlyRepChart'), {
                type: 'bar',
                data: { labels: dbData.monthlyLabels, datasets: [{ label: 'ครั้งรวมรายเดือน', data: dbData.monthlyCounts, backgroundColor: '#7a9172' }] }
            });

            new Chart(document.getElementById('monthlyTimeChart'), {
                type: 'bar',
                data: { labels: dbData.monthlyLabels, datasets: [{ label: 'นาทีรวมรายเดือน', data: dbData.monthlyTimes, backgroundColor: '#4CAF50' }] }
            });

            // --- วิเคราะห์สมรรถภาพรวม (Radar Chart) ---
            new Chart(document.getElementById('radarChart'), {
                type: 'radar',
                data: {
                    labels: ['ความแม่นยำ', 'พละกำลัง', 'ความทนทาน', 'การเคลื่อนไหว', 'วินัย'],
                    datasets: [{
                        label: 'สมรรถภาพปัจจุบัน',
                        data: dbData.radar,
                        backgroundColor: 'rgba(122, 145, 114, 0.2)',
                        borderColor: '#7a9172'
                    }]
                }
            });

            // --- ความคืบหน้าของเป้าหมายวันนี้ (Doughnut Chart) ---
            const todayCount = dbData.dailyCounts.length > 0 ? dbData.dailyCounts[dbData.dailyCounts.length - 1] : 0;
            const target = 100; // เป้าหมายสมมติ 100 ครั้งต่อวัน
            new Chart(document.getElementById('doughnutChart'), {
                type: 'doughnut',
                data: {
                    labels: ['ทำสำเร็จ', 'ยังเหลือ'],
                    datasets: [{
                        data: [todayCount, Math.max(0, target - todayCount)],
                        backgroundColor: ['#7a9172', '#f0f3ee']
                    }]
                }
            });
        };
        // จัดการการเปลี่ยน Dropdown
            document.getElementById('device_select').addEventListener('change', function() {
                window.location.href = 'statistics.php?id=' + this.value;
            });
        <?php endif; ?>
        
    </script>
</body>
</html>