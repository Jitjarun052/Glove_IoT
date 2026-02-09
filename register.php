<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">
</head>
<body>

    <div class="login-container">
        <div class="header">
            <div class="header-left">
                <a href="menu.php" class="back-arrow">←</a>
            </div>
            <div class="header-center">
                <div class="header-title">สมัครสมาชิก</div>
                <div class="header-subtitle">
                    ยังไม่มีบัญชีอยู่ไปหน้า <a href="login.php">เข้าสู่ระบบ</a>
                </div>
            </div>
            <div class="header-right-spacer"></div>
        </div>

        <div class="form-body">
            <form action="./api/register_process.php" method="POST">
                <div class="input-group">
                    <input type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required 
                           style="width: 100%; padding: 12px; background-color: #bdc9b8; border: 2px solid #555; box-sizing: border-box; font-size: 18px; color: #555; outline: none;">
                </div>
                
                <div class="input-group">
                    <input type="email" name="email" placeholder="กรุณากรอก email" required>
                </div>
                
                <div class="input-group">
                    <input type="phone" name="phone" placeholder="กรุณากรอกเบอร์โทรศัพท์" required>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="กรุณากรอกรหัสรผ่าน" required>
                </div>

                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="ยืนยันรหัสรผ่าน" required>
                </div>
                
                <button type="submit" class="btn-login">
                    สมัครสมาชิก
                </button>
            </form>
        </div>
    </div>

</body>
</html>