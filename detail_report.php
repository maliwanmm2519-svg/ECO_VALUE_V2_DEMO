<?php include("config.php");

$id = $_GET['id'] ?? ''; 

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM reports WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    
    echo"<script>
    alert('ลบสำเร็จ');
    window.location='show_report.php';
    </script>";
}  
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotion</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: transparent;
            margin: 0;
            padding: 15px 0;
        }
        .container {
            width: 95%;
            max-width: 1250px;
            margin: 0 auto;
        }
        .gallery {
            display: flex;
            flex-direction: column;
            gap: 30px;
            width: 100%;
        }
        .promo-card {

            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            width: 100%;
            height: 55vh;
            background-color: #ffffff;
            border-radius: 8px;
            border-right: 6px solid #035968;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .promo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(3, 66, 40, 0.15);
        }
        .promo-img-box {
            width: 320px;
            min-height: 170px;
            flex-shrink: 0;
            background-color: #f1f5f9;
        }
        .promo-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .promo-content {
            flex: 1;
            padding: 12px 25px 20px 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: left;
        }
        .promo-content h4 {
            margin-top: 8px;
            color: #004b2e;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.3;
        }
    </style>
</head>
<body>

<div class="container-fluid"> 
    <div class="gallery">
        <form action="" mothod="POST">
         <?php
        $sql = "SELECT * FROM reports WHERE id ='".$_GET['id']."'";
        $res = $conn->query("$sql");
        while($arr = $res->fetch()){
            ?>
            <div class="promo-card">
                <div class="promo-img-box">
                    <img src="image/<?php echo htmlspecialchars($arr['img']); ?>" alt="<?php echo htmlspecialchars($arr['title']); ?>">
                </div>

                <div class="promo-content">
                    <div>
                        <h4><?php echo htmlspecialchars($arr['name']); ?></h4>
                        <p class="tag"><?php echo htmlspecialchars($arr['detail']); ?></p>
                    </div>

                        <div>
                            <a href="show_report.php" class="btn btn-secondary btn-sm px-3">← ย้อนกลับ</a>
                            <a href="?delete=<?php echo $arr['id'];?>" class="btn btn-solid theme-danger" onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลบัญชีผู้ใช้รายนี้หรือไม่!');">ลบ</a>
                        </div>
                </div>
            </div>
        <?php
        }
        ?>
        </form>
    </div>
</div>

</body>
</html>
