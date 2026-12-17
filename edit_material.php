<?php 
session_start();
include("config.php");


$username = $_SESSION['username'];
$role = $_SESSION['role'];

$id = $_GET['id'];

if(isset($_POST['edit'])){
    $material_name = $_POST['material_name'];
    $buy_price = $_POST['buy_price'];
    $sell_price = $_POST['sell_price'];

    $sql = "UPDATE material SET material_name = ?, buy_price = ?, sell_price = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$material_name, $buy_price, $sell_price, $id]);

    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$username, $role, 'แก้ไขสินค้า ', $material_name]);

    echo"<script>
    alert('แก้ไขสินค้าสำเร็จ');
    window.location='add_material.php';
    </script>";
    exit();
}
$sql = "SELECT * FROM material WHERE id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$row = $res->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
    .card{
            border: 1px solid white;
            box-shadow: 0 5px 15px rgba(35, 67, 88, 0.28);
        }
    .icon-box{
            width: 40px;
            height: 40px;
            font-size: 24px;
        }   
</style>
</head>
<body>
    <div class="container-fluid p-4">

        <div class="card rounded-6 p-4 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #ffef63">✏️</div>
                <h4 class="fw-bold m-0">แก้ไขข้อมูลสินค้า</h4>
            </div>
            <hr>

            <form action="" method="post">
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ชื่อสินค้า</label>
                        <input type="text" name="menu_name" class="form-control" placeholder="กรอกชื่อเมนู" value="<?php echo $row['material_name'];?>" required>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ราคารับซื้อ</label>
                        <input type="text" name="menu_link" class="form-control" placeholder="ราคารับซื้อ"  min="0" step="0.01" value="<?php echo $row['buy_price'];?>" required>
                    </div>        
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ราคาขาย</label>
                        <input type="text" name="menu_link" class="form-control" placeholder="ราคาขาย"  min="0" step="0.01" value="<?php echo $row['sell_price'];?>" required>
                    </div>    
                </div>
                
                <button name="edit" type="submit" class="btn-solid theme-primary">บันทึกการแก้ไข</button>
                <button type="reset" class="btn-solid theme-white">คืนค่าเดิม</button>
                <a href="add_material.php" class="btn-solid theme-danger">ย้อนกลับ</a>
                
            </form>
        </div>
    </div>    
</body>
</html>