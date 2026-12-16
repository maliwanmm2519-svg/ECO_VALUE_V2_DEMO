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
            background-image: url('image/pexels-singkham-178541-1108572.jpg') !important;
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
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
        h1{
            color: #fff;
            text-shadow: 0 4px 8px #000000;
            font-size: 95px;
            margin-left: 25px;
            width: 45%;
        }
        h2{
            color: #009b46;
            text-shadow: 0 2px 4px #000000;
            font-size: 70px;
            margin-top: 8px;
            margin-left: 25px;
            width: 32%;
        }
        .text-anim_1{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            text-shadow: 0.18s ease;
            margin-right: 12px;
        }
        .text-anim_1:hover{
            transform: translateY(-4px);
        }
        .text-anim_1:active{
            transform: scale(0.97);
        }
        .text-anim_2{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            text-shadow: 0.18s ease;
            margin-right: 12px;
        }
        .text-anim_2:hover{
            transform: translateY(-4px);
        }
        .text-anim_2:active{
            transform: scale(0.97);
        }
        .card{
            background: #e5e7e665;
            margin-top: 35px;
            margin-left: 25px;
            width: 33%;
            padding: 12px;
        }
        .title_1{
            color: #fff;
            text-shadow: 1px 1px 2px #000000;
            font-size: 20px;
        }
        .title_2{
            color: #000000;
            text-shadow: 1px 1px 2px #00000000;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="navbar justify-content-between">
            <a href="homepage.php" class="btn-solid  btn-anim" style="background: #ffffff;">HOME</a>
            <a href="?page=promotion.php" class="btn-solid  btn-anim" style="background: #ffffff;">โปรโมชั่น</a>
            <a href="login_user.php" class="btn-solid  btn-anim" style="background: #ffffff;">LOGIN</a>
        </div>
    </nav>
    
    <div>
    <?php if($page == ''):?>
        <h1 class="fw-bold text-anim_1">WELCOME TO</h1>
        <h2 class="fw-bold text-anim_1">ECO VALUE</h2>
        <div class="container">
        <div class="card shadow">
            <div class="title_1 fw-bold">
            <p>Smart Recycling Made </p>
            <p>Rewarding. Check daily recycling rates,</p>
            <p>track your drop-offs in real time, </p>
            <p>andexchange your points for </p>
            <p>great rewards.</p>
            </div>
            <div class="title_2">
            <p>แพลตฟอร์มจัดการขยะรีไซเคิล</p>
            <p>และสะสมแต้มครบวงจร ตรวจสอบเรตราคาขยะ</p>
            <p> บันทึกยอดการส่งขยะแบบเรียลไทม์ </p>
            <p>และสะสมคะแนนเพื่อแลก</p>
            <p>ของรางวัลสุดคุ้ม</p>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div>
        <iframe src="<?php echo htmlspecialchars($page); ?>" style="width: 100%; height: 90vh; border: 0; display: block"></iframe>
        </div>
    <?php endif; ?>
    </div>
</body>
</html>