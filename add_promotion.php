<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

if(isset($_POST['add_promo'])){
    $title = $_POST['title'];
    $detail = $_POST['detail'];
    $img = $_FILES['img']['name'];
    
    $chk_title = $conn->prepare("SELECT * FROM promotion WHERE title = ?");
    $chk_title->execute([$title]);

    if($chk_title->fetch()){
        echo "<script>alert('มีโปรโมชั่นนี้อยู่ในระบบเเล้ว กรุณาตรวจสอบข้อเมูล เเละลองใหม่อรชีกครั้ง');
        window.history.back();
        </script>";
        exit();
    }

    move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);

    $stmt = $conn->prepare("INSERT INTO promotion(title, detail, img, date)
                          VALUES(?, ?, ?, NOW())");
    $stmt->execute([$title, $detail, $img]);

    echo "<script>alert('บันทึกข้อมูลการเพิ่มโปรโมชั่นสำเร็จ');
    window.location='add_promotion.php';
    </script>";
}
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM promotion WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    
    echo"<script>
    alert('ลบสำเร็จ');
    window.location='add_promotion.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add promotion</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        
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
            margin-left: 13%;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 2px #048075;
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
                    <center><h1 class="logo fw-bold">PROMOTIONS</h1></center>

                <form action="" method="POST" enctype="multipart/form-data">
                
                <center>
                <div class="mb-4">
                    <label for="title" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="title" placeholder="&nbsp; โปรโมชั่น" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="detail" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="detail" placeholder="&nbsp; รายละเอียด" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="img" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="file" class="form-control" name="img" placeholder="&nbsp; รูปภาพ" required>
                    </div>
                </div>
                 </center>
                 <br>

                
                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="add_promo" style="background: #e4e4e4;" value="ยืนยัน">&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                </div>
            </form>
            <hr>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>รูปภาพ</th>
                        <th>โปรโมชั่น</th>
                        <th>รายละเอียด</th>
                        <th>Date</th>
                        <th>Manage</th>
                    </tr>
                </thead>

                <?php
                $sql = "SELECT * FROM promotion";
                $res = $conn->query($sql);
                while($arr = $res->fetch()){
                    ?>
                    <tbody>
                        <tr>
                            <td><?php echo $arr['id'];?></td>
                            <td><img src="image/<?php echo $arr['img'];?>" alt="" width="80" height="50" class="card"/></td>
                            <td><?php echo $arr['title'];?></td>
                            <td><?php echo $arr['detail'];?></td>
                            <td><?php echo $arr['date'];?></td>
                            <td><a href="?delete=<?php echo $arr['id'];?>" 
                            class="btn-solid btn-sm theme-danger" onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลบัญชีผู้ใช้รายนี้หรือไม่!');">Delete</a>
                            <a href="edit_promotion.php?id=<?php echo $arr['id'];?>"
                            class="btn-solid btn-sm theme-warning">Edit</a></td>
                        </tr>
                    </tbody>
                 <?php
                }
                ?>
            </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>