<?php 
session_start();
include("config.php");
$id = $_SESSION['id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/simpleGridTemplate.css">
    <style>
        .container {
	width: 90%;
	margin-left: auto;
	margin-right: auto;
	background-color: #FFFFFF;
}
/* Header */
header {
	width: 100%;
	height: 10vh;
	background: linear-gradient(135deg, #1e4d8a, #2873af);
	border-bottom: 1px solid #353635;
    text-align: end;
}

.hero_header {
	color: #000000;
	text-align: center;
	margin: 0;
	letter-spacing: 4px;
}
/* About Section */
.text_column {
	width: 90%;
	text-align: left;
	font-weight: lighter;
	line-height: 25px;
	float: left;
	padding-left: 20px;
	padding-right: 20px;
	color: #000000;
}

.column {
	width: 50%;
	text-align: center;
	padding-top: 30px;
	float: left;
}
.intro .column h3 {
	color: #000000;
	text-align: center;
}
.intro .column p {
	color: #000000;
}
.cards {
	width: 100%;
	height: auto;
	max-width: 400px;
	max-height: 200px;
	opacity: 0.8;
}
.intro .column p {
	padding-left: 30px;
	text-align: justify;
	line-height: 25px;
	font-weight: lighter;
	margin-left: 20px;
	width: 100%;
	margin-top: 4%;
}

.intro {
	display: inline-block;
	background-color: #dddddd49;
    width: 100%;
}
.profile {
	width: 50%;
}
.gallery .thumbnail .tag {
	color: #5D5E5D;
	padding-bottom: 4px;
	padding-top: 4px;
	text-align: left;

}
.btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            margin-top: 12px;
            margin-right: 8px;
            width: 90px;
            height: 4vh;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #08aad3;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
.card-anim{
    transition: transform 0.18s ease;
    background: 0.18s ease;
    box-shadow: 0.18s ease;
    margin-top: 75px;
    background: #ffffff4f;
    width: 45%;

}
.card-anim:hover{
    transform: translateY(-4px);
    color: #fff;
    box-shadow: 0 2px 4px #039797;;
}
.card-anim:active{
    transform: scale(0.97);
    box-shadow: 0 2px 4px #039797;
}
        
    </style>
</head>
<body>
    <div class="container-fluid"> 
        <header class="header">
           <a href="edit_user.php" class="btn-solid btn-anim theme-light">แก้ไขข้อมูล</a>
        </header>
        <?php
        $sql = "SELECT * FROM user WHERE id='$id'";
        $res = $conn->query($sql);
        while($arr = $res->fetch()){
            ?>

    <section class="intro">
    <div class="column">
      <h3><?php echo $arr['username'];?></h3>
      <img src="image/images (1).jpg" alt="" class="profile"> </div>
      <div class="card shadow card-anim">
    <div class="column">
      <p class="fw-bold" style="font-size: 25px">ชื่อ-สกุล : <?php echo $arr['fullname'];?></p>
      <p style="font-size: 20px">รหัสผ่าน : <?php echo $arr['password'];?></p>
      <p style="font-size: 20px">Email : <?php echo $arr['email'];?></p>
      <p style="font-size: 20px">เบอร์โทร : <?php echo $arr['phone'];?></p>
      <p style="font-size: 22px">แต้ม : <span class="badge bg-warning"><?php echo $arr['point'];?></span></p>
    </div>
    </div>
  </section>
  <?php
        }
        ?>
</div>
</body>
</html>