<?php
include("config.php");
$pge = $_GET['page'] ?? 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>promotion</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="bootstrap/css/eCommerceStyle.css" rel="stylesheet" type="text/css">
<style>
    a:hover {
	color: rgba(255,255,255,1.00);
    }
    /*header*/
    header {
	font-family: 'Montserrat', sans-serif;
	color: rgba(146,146,146,1.00);
	font-size: 16px;
	font-style: normal;
	font-weight: 400;
}
    .offer {
	font-family: 'Montserrat', sans-serif;
	clear: both;
	background-image: url('image/pexels-singkham-178541-1108572.jpg');
	color: rgba(146,146,146,1.00);
	padding-left: 115px;
	padding-top: 15px;
	padding-bottom: 25px;
}
.logo{
    color: #ffffff;
    text-shadow: 0 1px 2px #000000;
    font-size: 45px;
}
.content{
    background-color: #ffffff;
}
.content {
	clear: both;
	overflow: auto;
	padding-top: 29px;
}

/* main content of the site */
.content .mainContent {
	float: left;
	width: 95%;
	text-align: center;
	padding-left: 4%;
}

h2{
    color: #000000;
}
/* Whole page content */
.mainWrapper {
	width: 100%;
}

.content .mainContent .productRow {
	overflow: auto;
	color: rgba(146,146,146,1.00);
}
/* Each product Information in the catalog */
.mainContent .productRow .productInfo {
	
	padding-left: 5%;
	padding-right: 5%;
	width: 22%;
}
/* Content holder for products in catalog*/
.productRow .productInfo .productContent {
	margin-top: 45px;
	position: relative;
	top: -37px;
	font-size: 14px;
	font-family: source-sans-pro, sans-serif;
	font-style: normal;
	font-weight: 200;
	color: #000000;
	white-space: pre-wrap;
}
/* Buy button for products in catalog */
.btn-anim{
    transition: transform 0.18s ease;
    background: 0.18s ease;
    box-shadow: 0.18s ease;
	position: relative;
	top: -48px;
	width: 50%;
	background-color: #d4d4d4;
	height: 35px;
	color: #000000;
	border-style: none;
	font-size: 14px;
	text-transform: uppercase;
	margin-top: 8px;
	border-radius: 6px;
}
.btn-anim:hover{
    transform: translateY(-4px);
    color: #ffffff;
    box-shadow: 0 2px 4px #0ba4ca;
}
.btn-anim:active{
    transform: scale(0.97);
    box-shadow: 0 2px 4px #0295b9;
}
.brand{
    color: #fff;
    font-size: 14px;
    margin-top: 5px;
}
</style>
</head>
<body>
<div class="mainWrapper">
  <header> 
  </header>
  <section class="offer"> 
    <h2 class="logo">OFFER PROMOTIONS</h2>
    <p class="brand">REALLY AWESOME DISCOUNTS THIS CHRISTMAS</p>
  </section>
  <div class="content">  
    </section>
    <section class="mainContent">
      <div class="productRow">
        <?php
        $sql = "SELECT * FROM promotion ORDER BY id DESC";
        $res = $conn->query("$sql");
        while($arr = $res->fetch()){
            ?>
        <article class="productInfo">
          <div><img alt="sample" src="image/<?php echo htmlspecialchars($arr['img']);?>"></div>

          <p class="productContent"><?php echo htmlspecialchars($arr['title']);?></p>
          <a href="detail_promo.php?id=<?php echo $arr['id']; ?>" class="btn-anim" style="display: inline-block; text-decoration: none; line-height: 35px;">
    ดูรายละเอียด
</a>
        </article>
        <?php
        }
        ?>
      </div>
    </section>
  </div>

</div>
</body>
</html>
