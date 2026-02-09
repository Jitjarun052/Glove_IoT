<?php
// api/get_stats.php
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}

$user_id = $_SESSION['user_id'];
$device_id = isset($_GET['id']) ? $_GET['id'] : 'all';

// --- 1. เตรียมเงื่อนไข SQL ตามการเลือกเครื่อง ---
$where_clause = ($device_id === 'all') ? "WHERE user_id = ?" : "WHERE user_id = ? AND device_id = ?";
$params = ($device_id === 'all') ? [$user_id] : [$user_id, $device_id];
$types = ($device_id === 'all') ? "i" : "ii";

// --- 2. สรุปตัวเลขใน Cards ---
$sql_sum = "SELECT SUM(count) as total_count, COUNT(DISTINCT DATE(created_at)) as total_days, SUM(duration) as total_time FROM history $where_clause";
$stmt = $conn->prepare($sql_sum);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$summary = $stmt->get_result()->fetch_assoc();

// --- 3. ข้อมูลกราฟรายวัน (7 วันล่าสุด) ---
$sql_daily = "SELECT DATE_FORMAT(created_at, '%d %b') as label, SUM(count) as counts, SUM(duration) as times 
              FROM history $where_clause GROUP BY DATE(created_at) ORDER BY created_at ASC LIMIT 7";
$stmt_daily = $conn->prepare($sql_daily);
$stmt_daily->bind_param($types, ...$params);
$stmt_daily->execute();
$daily_res = $stmt_daily->get_result();

$daily_labels = []; $daily_counts = []; $daily_times = [];
while($row = $daily_res->fetch_assoc()){
    $daily_labels[] = $row['label'];
    $daily_counts[] = (int)$row['counts'];
    $daily_times[] = (int)$row['times'];
}

// --- 4. ข้อมูลกราฟรายเดือน (สรุปรายเดือนทั้งหมด) ---
$sql_monthly = "SELECT DATE_FORMAT(created_at, '%b %Y') as label, SUM(count) as counts, SUM(duration) as times 
                FROM history $where_clause GROUP BY MONTH(created_at), YEAR(created_at) ORDER BY created_at ASC";
$stmt_monthly = $conn->prepare($sql_monthly);
$stmt_monthly->bind_param($types, ...$params);
$stmt_monthly->execute();
$monthly_res = $stmt_monthly->get_result();

$monthly_labels = []; $monthly_counts = []; $monthly_times = [];
while($row = $monthly_res->fetch_assoc()){
    $monthly_labels[] = $row['label'];
    $monthly_counts[] = (int)$row['counts'];
    $monthly_times[] = (int)$row['times'];
}

// --- 5. วิเคราะห์สมรรถภาพ (Radar Chart) ---
$sql_radar = "SELECT AVG(CAST(REPLACE(accuracy, '%', '') AS UNSIGNED)) as avg_acc FROM history $where_clause";
$stmt_radar = $conn->prepare($sql_radar);
$stmt_radar->bind_param($types, ...$params);
$stmt_radar->execute();
$radar_stats = $stmt_radar->get_result()->fetch_assoc();

// คำนวณคะแนน 5 ด้าน (เต็ม 100)
$radar_data = [
    round($radar_stats['avg_acc'] ?? 0), // ความแม่นยำ
    min(100, round(($summary['total_count'] ?? 0) / 10)), // พละกำลัง
    min(100, round(($summary['total_time'] ?? 0) / 5)), // ความทนทาน
    85, // การเคลื่อนไหว (ค่าตัวอย่าง)
    ($summary['total_days'] > 0) ? 95 : 0 // วินัย (คำนวณจากการมีประวัติการฝึก)
];
?>