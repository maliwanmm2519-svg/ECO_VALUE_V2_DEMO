<?php
include("config.php");

if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if($password !== $confirm_password){
        echo "<script>alert('รหัสผ่านไม่ตรงกันกรุณากรอกรหัสผ่านใหม่อีกครั้ง');
        window.history.back();
        </script>";
        exit();
    }

    $chk_user = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $chk_user->execute([$username]);

    $chk_submit = $conn->prepare("SELECT * FROM submit_user WHERE username = ?");
    $chk_submit->execute([$username]);

    if($chk_user->fetch() || $chk_submit->fetch()){
        echo "<script>alert('ชื่อผู้ใช้นี้มีคนใช้เเล้ว หรือได้ทำการสมัครสมาชิกมาเเล้ว กรุณาตรวจสอบความถูกต้องของข้อมูล เเละลองใหม่อีกครั้งในชื่ออื่น');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO submit_user(username, password, fullname, email, phone, date)
                          VALUES(?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$username, $password, $fullname, $email, $phone]);

    echo "<script>alert('บันทึกข้อมูลการสมัครสมาชิกสำเร็จ โปรดรอการอนุมัติจากผู้ดูเเลระบบ');
    window.location='login_user.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกใหม่</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background: #fff;
            color: #000;
        }
        .card-box{
            margin-top: 25px;
            box-shadow: 0 4px 8px #05c595;
            padding: 25px;
            border-radius: 12px;
        }
        .logo{
            margin-bottom: 25px;
            font-size: 55px;
            color: #ffffff;
            text-shadow: 0 2px 4px #000000;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #05c595;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>
    <div class="row justify-content-center">
    <div class="container" style="max-width: 55%">
            <div class="card-box">
                <div class="md-9">
                    <center><h1 class="logo fw-bold">ECO VALUE</h1></center>

                <form action="" method="POST">
                
                <center>
                <div class="mb-4">
                    <label for="username" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="username" placeholder="&nbsp; กรอกชื่อผู้ใช้ (Username)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="password" class="form-control" name="password" placeholder=" &nbsp;กรอกรหัสผ่าน (Password)" 
                        pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" title="รหัสผ่านต้องมีไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="confirm_password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="password" class="form-control" name="confirm_password" placeholder="&nbsp; ยืนยันรหัสผ่าน (confirm_password)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="fullname" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="fullname" placeholder="&nbsp; กรอก ชื่อ-สกุล (Fullname)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="email" placeholder="&nbsp; กรอกอีเมล (Email)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="phone" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="phone" placeholder="&nbsp; เบอร์โทร (Phone-number)" required>
                    </div>
                </div><br>

                
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="submit" style="background: #e4e4e4;" value="ยืนยัน">&nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="login_user.php" class="btn-solid  btn-anim" style="background: #dadada;">ยกเลิก</a>
                    </div>
                </div>
            </center>
            </form>
            
                </div>
            </div>
        </div>
    </div>
</body>
</html>