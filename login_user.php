<?php
session_start();
include("config.php");

if(isset($_POST['login_user'])){
    if($_POST['username']){
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = :un AND password = :pa AND role = 'user'");
        $stmt->execute([
            ':un' => trim($_POST['username']),
            ':pa' => trim($_POST['password'])
        ]);
        $row = $stmt->fetch();

        if($row){
            if($row['status'] == 'on'){
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = 'user';
                $_SESSION['status'] = 'on';
                header("Location:index_user.php");
                exit();
            }
            else{
                echo "<script>alert('บัญชีผู้ใช้ของคุณถูกระงับการใช้งานในขณะนี้ กรุณาลองใหม่อีกครั้งในภายหลัง');
                window.location='login_user.php';
                </script>";
                exit();
            }
        }
    }
    echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้องกรุณาลองใหม่อีกครั้ง!');
    window.location='login_user.php';
    </script>";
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
            height: 52vh;
        }
        .logo{
            margin-bottom: 25px;
            font-size: 50px;
            color: #07376d;
            font-family: 'Arial Black', 'Segoe UI', Tahoma, sans-serif;
            letter-spacing: 2px; /* เพิ่มระยะห่างตัวอักษรให้ดูโปร่ง */

        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #0a5ecc;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>
    <br>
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
                        <input type="submit" class="btn-solid btn-anim" name="login_user" style="background: #023aa1; color: #ffffff;" value="เข้าสู่ระบบ">&nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="homepage.php" class="btn-solid  btn-anim" style="background: #dadada;">ยกเลิก</a>
                    </div>
                </div>
                </center>
            </form>

                </div>
            </div>
        </div>
                <center>
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <a href="register.php">สมัครสมาชิก</a>&nbsp;|
                        <a href="forgot_password.php">ลืมรหัสผ่าน?</a>
                    </div>
                </div>
                </center>
    </div>
</body>
</html>