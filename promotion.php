<?php
include("config.php");
$pge = $_GET['page'] ?? 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>eCommerce template By Adobe Dreamweaver</title>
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
	background: linear-gradient(135deg, #1e4d8a, #2873af);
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
/* Sidebar */
.content .sidebar {
	font-family: 'Montserrat', sans-serif;
	color: rgba(146,146,146,1.00);
	float: left;
	width: 20%;
	padding-left: 3%;
	padding-right: 3%;
	text-align: center;
	background-color: rgba(246,246,246,1.00);
	padding-top: 36px;
	height: 784px;
}
/* main content of the site */
.content .mainContent {
	float: left;
	width: 70%;
	text-align: center;
	padding-left: 4%;
}
/*menubar's properties for menus in sidebar */
.content .sidebar #menubar {
	text-align: left;
	color: rgba(146,146,146,1.00);
	position: relative;
	left: 0%;
}
/* Search field in sidebar */
.content .sidebar #search {
	width: 100%;
	border-radius: 0px;
	height: 42px;
	text-align: center;
	color: rgba(208,207,207,1.00);
	font-size: 14px;
	;
	margin-bottom: 21px;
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
	float: left;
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
    <h2 class="logo">OFFER 50%</h2>
    <p class="brand">REALLY AWESOME DISCOUNTS THIS JULY</p>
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

          <p class="productContent">Content holder </p>
          <a href="detail_promo.php?id=<?php echo $arr['id']; ?>" class="btn-anim" style="display:inline-block; text-decoration:none; line-height:35px;">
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
