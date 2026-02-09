<?php
    session_start();
    require_once './api/db_config.php';

    // 1. รับค่า id จาก URL (ถ้ามี)
    $target_device_id = isset($_GET['device_id']) ? $_GET['device_id'] : '';

    // 2. ดึงรายชื่ออุปกรณ์ทั้งหมดของผู้ใช้มาใส่ใน Dropdown
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM device WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $devices = [];
    while ($row = $result->fetch_assoc()) {
        $devices[] = $row;
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลจากเซ็นเซอร์</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">
</head>
<body>

    <div class="login-container sensor-page">
        <div class="header">
            <div class="header-left">
                <a href="menu.php" class="back-arrow"><i class="fa-solid fa-arrow-left"></i></a>
            </div>
            <div class="header-center">
                <div class="header-title">ข้อมูลจากเซ็นเซอร์</div>
            </div>
            <div class="header-right">
                <a href="history.php" class="history-quick-btn" title="ดูประวัติย้อนหลัง">
                    <i class="fa-solid fa-clock-history"></i>
                </a>
            </div>
        </div>

        <div class="sensor-content-wrapper">
            <div class="settings-row">
                <div class="device-selector-container mini">
                    <label for="device_select">อุปกรณ์:</label>
                    <select id="device_select" class="modern-select">
                        <option value="">-- เลือกอุปกรณ์ --</option>
                        <?php foreach ($devices as $dev): ?>
                            <option value="<?php echo $dev['device_id']; ?>" 
                                <?php echo ($dev['device_id'] == $target_device_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dev['device_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="target-selector-container mini">
                    <label for="target_days">เป้าหมาย (วัน):</label>
                    <select id="target_days" class="modern-select">
                        <option value="7">7 วัน</option>
                        <option value="15">15 วัน</option>
                        <option value="30" selected>30 วัน</option>
                    </select>
                </div>

                <div class="target-selector-container mini">
                    <label for="target_minutes">เป้าหมายเวลา (นาที):</label>
                    <select id="target_minutes" class="modern-select">
                        <option value="1">1 นาที</option>
                        <option value="10">10 นาที</option>
                        <option value="20">20 นาที</option>
                        <option value="30" selected>30 นาที</option>
                    </select>
                </div>
            </div>

            <div class="sensor-card large">
                <div class="digital-timer">
                    <div class="icon-pulse">
                        <i class="fa-solid fa-hourglass-half fa-spin-slow"></i>
                    </div>
                    <div class="time-data">
                        <span id="live-timer-display" class="number">00:00</span>
                        <span class="unit">นาที:วินาที</span>
                    </div>
                </div>
                <p class="label-text">เวลาที่ฝึกไปแล้วในรอบนี้</p>
            </div>

            <div class="device-status-bar">
                <span id="current-device-display" class="device-name">รอกดเลือกอุปกรณ์</span>
                <span class="status-badge online"><span class="pulse"></span> ออนไลน์</span>
            </div>

            <div class="main-sensor-grid">
                <div class="sensor-card large main-display">
                    <div class="ring-container">
                        <canvas id="iotProgressRing"></canvas>
                        <div class="ring-label">
                            <span id="live-count" class="number">0</span>
                            <span class="unit">ครั้ง</span>
                        </div>
                    </div>
                    <p class="label-text">จำนวนครั้งสะสมวันนี้</p>
                </div>

                <div class="sensor-card large">
                    <div class="day-progress-visual">
                        <div class="day-circle">
                            <span id="completed-days" class="number">12</span>
                            <span class="separator">/</span>
                            <span id="total-target-days" class="total">30</span>
                        </div>
                        <p class="unit-label">วัน</p>
                    </div>
                    <p class="label-text">ความคืบหน้าตามเป้าหมาย</p>
                </div>

                <div class="sensor-card small accent-soft">
                    <div class="icon-box"><i class="fa-solid fa-bullseye"></i></div>
                    <div class="sub-data">
                        <p>ความแม่นยำ</p>
                        <span id="live-accuracy" class="val">0 %</span>
                    </div>
                </div>

                <div class="sensor-card small accent-soft">
                    <div class="icon-box"><i class="fa-solid fa-stopwatch"></i></div>
                    <div class="sub-data">
                        <p>ระยะเวลาฝึกรวม</p>
                        <span id="live-timer" class="val">0 min</span>
                    </div>
                </div>
            </div>

            <div class="action-footer">
                <a href="history.php" class="btn-green-outline">
                    <i class="fa-solid fa-list-check"></i> รายการประวัติย้อนหลัง
                </a>
            </div>
        </div>
    </div>

    <script>
        // 1. ตั้งค่าตัวแปร Global
        let timerInterval;
        let progressChart;

        window.addEventListener('DOMContentLoaded', (event) => {
            // สร้างกราฟวงแหวน
            initChart();
            
            const urlParams = new URLSearchParams(window.location.search);
            const deviceIdFromUrl = urlParams.get('id');
            
            if (deviceIdFromUrl) {
                document.getElementById('device_select').value = deviceIdFromUrl;
            }
            
            // เรียกข้อมูลครั้งแรก
            updateDashboard(); 
        });

        // 2. ฟังก์ชันสร้างกราฟ
        function initChart() {
            const ctxRing = document.getElementById('iotProgressRing').getContext('2d');
            progressChart = new Chart(ctxRing, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [0, 100],
                        backgroundColor: ['#7a9172', '#f0f3ee'],
                        borderWidth: 0,
                        borderRadius: 50,
                        cutout: '85%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { tooltip: { enabled: false } },
                    animation: { duration: 500 }
                }
            });
        }

        // 3. ฟังก์ชันนับเวลาฝึก (นับเดินหน้า)
        function startTrainingTimer() {
            clearInterval(timerInterval);
            
            const targetMinutes = parseInt(document.getElementById('target_minutes').value);
            let secondsElapsed = 0; 
            
            timerInterval = setInterval(() => {
                secondsElapsed++;
                let mins = Math.floor(secondsElapsed / 60);
                let secs = secondsElapsed % 60;
                
                document.getElementById('live-timer-display').innerText = 
                    `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                
                if(document.getElementById('live-timer')) {
                    document.getElementById('live-timer').innerText = mins + " min";
                }

                // ตรวจสอบเมื่อครบเวลาเป้าหมาย
                if (mins >= targetMinutes) {
                    clearInterval(timerInterval);
                    
                    // สั่งบันทึกข้อมูลอัตโนมัติ
                    saveTrainingResult(mins);
                    
                    alert("ยินดีด้วย! คุณฝึกครบตามเป้าหมาย " + targetMinutes + " นาทีและบันทึกข้อมูลเรียบร้อยแล้ว");
                    
                    const timerIcon = document.querySelector('.icon-pulse i');
                    if (timerIcon) {
                        timerIcon.classList.remove('fa-spin-slow');
                        timerIcon.style.color = "#4CAF50";
                    }
                }
            }, 1000);
        }

        // ฟังก์ชันส่งข้อมูลไปบันทึกที่หลังบ้าน (AJAX)
        function saveTrainingResult(finalMinutes) {
            const deviceId = document.getElementById('device_select').value;
            const count = document.getElementById('live-count').innerText;
            const accuracy = document.getElementById('live-accuracy').innerText;
            const speed = document.getElementById('live-speed') ? document.getElementById('live-speed').innerText : '0';

            const formData = new FormData();
            formData.append('device_id', deviceId);
            formData.append('count', count);
            formData.append('accuracy', accuracy);
            formData.append('duration', finalMinutes);
            formData.append('speed', speed);

            fetch('./api/save_history.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    console.log("บันทึกข้อมูลสำเร็จ");
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // 4. ฟังก์ชันหลักในการอัปเดตข้อมูลหน้าจอ
        function updateDashboard() {
            const selectElement = document.getElementById('device_select');
            const targetDaysElement = document.getElementById('target_days');
            const targetMinutesElement = document.getElementById('target_minutes');
            
            const selectedDevice = selectElement.value;
            const targetDays = targetDaysElement.value;

            if (!selectedDevice) return;

            // เริ่มตัวนับเวลาใหม่เมื่อมีการเลือกอุปกรณ์
            startTrainingTimer();

            // ข้อมูลจำลอง (Mock Data)
            const mockData = {
                '1': { count: 35, accuracy: 95, doneDays: 5 },
                '2': { count: 12, accuracy: 88, doneDays: 12 },
                '3': { count: 50, accuracy: 98, doneDays: 28 }
            };

            const data = mockData[selectedDevice] || { count: 0, accuracy: 0, doneDays: 0 };

            // อัปเดต UI ส่วนต่างๆ
            const deviceDisplayText = selectElement.options[selectElement.selectedIndex].text;
            document.getElementById('current-device-display').innerText = deviceDisplayText;
            document.getElementById('live-count').innerText = data.count;
            document.getElementById('live-accuracy').innerText = data.accuracy + ' %';
            document.getElementById('completed-days').innerText = data.doneDays;
            document.getElementById('total-target-days').innerText = targetDays;

            // อัปเดตกราฟวงแหวน
            progressChart.data.datasets[0].data = [data.count, (data.count > 100 ? 0 : 100 - data.count)];
            progressChart.update();
        }

        // 5. จัดการ Event Listeners
        document.getElementById('device_select').addEventListener('change', function() {
            const selectedId = this.value;
            if (selectedId) {
                // เปลี่ยน URL เพื่อรักษาสถานะ และฟังก์ชัน updateDashboard จะถูกเรียกเมื่อโหลดหน้าใหม่
                window.location.href = 'sensor_data.php?id=' + selectedId;
            }
        });

        document.getElementById('target_days').addEventListener('change', updateDashboard);
        
        if(document.getElementById('target_minutes')) {
            document.getElementById('target_minutes').addEventListener('change', updateDashboard);
        }

        // ปุ่มรายการประวัติย้อนหลัง
        const historyBtn = document.querySelector('.btn-green-outline');
        if (historyBtn) {
            historyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedId = document.getElementById('device_select').value;
                window.location.href = selectedId ? 'history.php?id=' + selectedId : 'history.php';
            });
        }
    </script>
</body>
</html>