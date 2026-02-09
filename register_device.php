

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนอุปกรณ์</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="./img/glove_sensor.png" type="image/x-icon">

</head>
<body>

    <div class="login-container register-device">
        <div class="header">
            <div class="header-left">
                <a href="menu.php" class="back-arrow"><i class="fa-solid fa-arrow-left"></i></a>
            </div>

            <div class="header-center">
                <div class="header-title">ลงทะเบียนอุปกรณ์</div>
            </div>

            
        </div>

        <div class="form-body">
            <form action="./api/save_device.php" method="POST">
                <div class="input-group modern-input">
                    <label for="device_name"><i class="fa-solid fa-microchip"></i> ชื่ออุปกรณ์</label>
                    <input type="text" id="device_name" name="device_name" placeholder="ระบุชื่ออุปกรณ์ เช่น Glove-01" required>
                </div>

                <div class="input-group modern-input">
                    <label for="serial_number"><i class="fa-solid fa-barcode"></i> Serial Number</label>
                    <input type="text" id="serial_number" name="serial_number" placeholder="ระบุหมายเลขซีเรียล" required>
                </div>
                
                <button type="submit" class="btn-login btn-save">
                    <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
                </button>
            </form>
        </div>
    </div>

</body>
</html>