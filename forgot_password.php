<?php
session_start();
include("config.php");
if(isset($_POST['reset_password'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_pass = trim($_POST['new_password']);

    $stmt = $comm->prepare("SELECT * FROM user WHERE username = :un AND email = :em");
    $stmt->execute([
        ':un' => $username,
        ':em' => $email
    ]);
    $row = $stmt->fetch();

    if($row){
        $stmt_update = $conn->prepare("UPDATE user SET password = :pa WHERE id = :id");
        $stmt_update->execute([
            ':un' => $new_pass,
            ':id' => $row['id']
        ]);

        if($row['role'] === 'admin'){
            echo "<script>alert('รีเซ็ทรหัสผ่านสำเร็จเเล้ว กรุณาเข้าสู่ระบบอีกครั้ง!');
            window.location='login_admin.php';
            </script>";
        }
        else{
            echo "<script>alert('รีเซ็ทรหัสผ่านสำเร็จเเล้ว กรุณาเข้าสู่ระบบอีกครั้ง!');
            window.location='login_user.php';
            </script>";
        }
        exit();
    }
    else{
        echo "<script>alert('ไม่พบชื่อผู้ใช้หรืออีเมลนี้อยู่ในระบบ กรุณาตรวจสอบความถูกต้องเเละลองใหม่อีกครั้ง');
            window.history.back();
            </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login_user</title>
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
            margin-top: 85px;
            box-shadow: 0 2px 4px #08305e;
            padding: 25px;
            border-radius: 12px;
        }
        .logo{
            margin-bottom: 25px;
            font-size: 50px;
            color: #032a57;
            font-family: 'Arial Black', 'Segoe UI', Tahoma, sans-serif;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #044ba8;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>
    <div class="row justify-content-center">
    <div class="container" style="max-width: 35%">
            <div class="card-box">
                <div class="md-9">
                    <center><h1 class="logo fw-bold">รีเซ็ทรหัสผ่าน</h1></center>

                <form action="" method="POST">
                
                <center>
                <div class="mb-4">
                    <label for="username" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="username" placeholder="&nbsp; กรอกชื่อผู้ใช้ (Username)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="email" placeholder="&nbsp; กรอกอีเมล (Email)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="new_password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="password" class="form-control" name="new_password" placeholder=" &nbsp;กรอกรหัสผ่าน (Password)" 
                        pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" title="รหัสผ่านต้องมีไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                    </div>
                </div><br>

                
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="reset_password" style="background: #0a2d6e; color: #fff;" value="ยืนยัน">&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="reset" class="btn-solid btn-anim" name="reset" style="background: #e4e4e4;" value="ยกเลิก">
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