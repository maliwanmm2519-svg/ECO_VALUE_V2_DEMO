<?php
include("config.php");
$page = $_SESSION['page'] ?? ($_GET['page'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME PAGE</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background-image: url('image/pexels-sanynjez-gao-2161888371-39445588.jpg') !important;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }
        .navbar{
            background: #00000000;
            display: flex ;
            justify-content: end;
        }
        .brand{
            margin-top: 15px;
            margin-bottom: 15px;
            font-size: 45px;
            color: #ffffff;
            text-shadow: 0 2px 4px #000000;
            text-align: start;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
            margin-top: 12px;
            margin-right: 12px;
            color: #000000;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #05c595;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
        h1{
            color: #fff;
            text-shadow: 0 2px 4px #000000;
            font-size: 65px;
            margin-left: 25px;
        }
        h2{
            color: #c20202;
            text-shadow: 0 2px 4px #000000;
            font-size: 50px;
            margin-top: 8px;
            margin-left: 25px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="navbar justify-content-between">
            <a href="homepage.php" class="btn-solid  btn-anim" style="background: #c9c9c9;">HOME</a>
            <a href="?page=promotion.php" class="btn-solid  btn-anim" style="background: #dadada;">โปรโมชั่น</a>
            <a href="?page=report.php" class="btn-solid  btn-anim" style="background: #dadada;">รายงาน</a>
            <a href="login_user.php" class="btn-solid  btn-anim" style="background: #dadada;">LOGIN</a>
        </div>
    </nav>
    <div>
    <?php if($page == ''):?>
        <h1 class="fw-bold">WELCOME TO</h1>
        <h2 class="fw-bold">ECO VALUE</h2>
    <?php else: ?>
        <div>
        <iframe src="<?php echo htmlspecialchars($page); ?>" style="width: 100%; height: 90vh; border: 0; display: block"></iframe>
        </div>
    <?php endif; ?>
    </div>
</body>
</html>