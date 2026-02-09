<?php
// เริ่มต้นใช้งาน session เพื่อให้ระบบรู้ว่าต้องการจัดการ session ของใคร
session_start();

// ลบข้อมูลตัวแปร session ทั้งหมด (เช่น user_id, fullname)
$_SESSION = array();

// ทำลาย session ที่เก็บไว้ในฝั่ง Server ทั้งหมด
session_destroy();

// ส่งผู้ใช้งานกลับไปที่หน้า Login หรือหน้าแรกของเว็บไซต์
echo "<script>
    alert('ออกจากระบบเรียบร้อยแล้ว');
    window.location.href = '../menu.php';
</script>";
exit();
?>