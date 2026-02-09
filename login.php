<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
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
                <div class="header-title">เข้าสู่ระบบ</div>
                <div class="header-subtitle">
                    ยังไม่มีบัญชีอยู่ไปหน้า <a href="register.php">สมัครสมาชิก</a>
                </div>
            </div>

            <div class="header-right-spacer"></div>
        </div>

        <div class="form-body">
            <form action="./api/login_process.php" method="POST">
                <div class="input-group">
                    <input type="email" name="email" placeholder="กรุณากรอกอีเมล" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="กรุณากรอกรหัสผ่าน" required>
                </div>

                <button type="submit" class="btn-login">
                        เข้าสู่ระบบ
                </button>
            </form>
        </div>
    </div>

</body>
</html>
