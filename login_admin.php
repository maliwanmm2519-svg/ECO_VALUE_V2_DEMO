<?php
session_start();
include('config.php');

if(isset($_POST['login_admin'])){
    if($_POST['username']){
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = :u AND password = :p AND role = 'admin'");
        $stmt->execute([
            ':u' => trim($_POST['username']),
            ':p' => trim($_POST['password'])
        ]);
        $row = $stmt->fetch();

        if($row){
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = 'admin';
            header("Location:index_admin.php");
            exit();
        }
    }
    echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง!');
    window.location='login_admin.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login_admin</title>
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
            margin-top: 95px;
            box-shadow: 0 2px 4px #0d7553;
            padding: 25px;
            border-radius: 12px;
            height: 55vh;
        }
        .logo{
            margin-bottom: 25px;
            font-size: 60px;
            color: #075844;
            text-shadow: 0 2px 4px #14a071;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 85px;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #058fc5;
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
                        required>
                    </div>
                </div><br>

                
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="login_admin" style="background: #e2e2e2;" value="เข้าสู่ระบบ">
                        <a href="forgot_password.php" class="btn-solid  btn-anim" style="background: #e2e2e2;">ลืมรหัสผ่าน?</a>
                    </div>
                </div></center>
            </form>

                </div>
            </div>
        </div>
    </div>
</body>
</html>