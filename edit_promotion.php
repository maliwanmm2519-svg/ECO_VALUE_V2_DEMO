<?php
$id = $_GET['id'] ?? 0;
include("config.php");

if(isset($_POST['edit_promo'])){
    $title = $_POST['title'];
    $detail = $_POST['detail'];
    $img = $_FILES['img']['name'];
    
    $chk_title = $conn->prepare("SELECT * FROM promotion WHERE title = ?  AND id != ?");
    $chk_title->execute([$title, $id]);

    if($chk_title->fetch()){
        echo "<script>alert('มีโปรโมชั่นนี้อยู่ในระบบเเล้ว กรุณาตรวจสอบข้อเมูล เเละลองใหม่อรชีกครั้ง');
        window.history.back();
        </script>";
        exit();
    }

    if($img != ''){
    move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);

    $stmt = $conn->prepare("UPDATE promotion SET title =?, detail = ?, img = ?, date = NOW() WHERE id = ?");
    $stmt->execute([$title, $detail, $img, $id]);
    }
    else{
        $stmt = $conn->prepare("UPDATE promotion SET title =?, detail = ?, date = NOW() WHERE id = ?");
        $stmt->execute([$title, $detail, $id]);
    }
    echo "<script>alert('บันทึกข้อมูลการเเก้ไขโปรโมชั่นสำเร็จ กรุณาตรวจสอบความถูกต้องของข้อมูลอีกครั้ง');
    window.location='add_promotion.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit promotion</title>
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
            box-shadow: 0 2px 2px #a8a8a8;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>
    <div class="row justify-content-center">
    <div class="container-fluid">
            <div class="card-box">
                <div class="md-9">
                    <center><h1 class="logo fw-bold">ECO VALUE</h1></center>
                
                <?php
                $sql = "SELECT * FROM promotion WHERE id ='$id'";
                $res = $conn->query($sql);
                $arr = $res->fetch();
                ?>
                <form action="" method="POST" enctype="multipart/form-data">
                
                <center>
                <div class="mb-4">
                    <label for="id" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="id" value="<?php echo $arr['id'];?>">
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="title" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="title" placeholder="&nbsp; โปรโมชั่น" value="<?php echo $arr['title'];?>">
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="detail" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="detail" placeholder="&nbsp; รายละเอียด" value="<?php echo $arr['detail'];?>">
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="img" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="file" class="form-control" name="img" placeholder="&nbsp; รูปภาพ" value="<?php echo $arr['img'];?>">
                    </div>
                </div><br>

                
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="edit_promo" style="background: #e4e4e4;" value="ยืนยัน">&nbsp;&nbsp;&nbsp;&nbsp;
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