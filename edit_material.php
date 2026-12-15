<?php include("config.php");

$id = $_GET['id'];

if(isset($_POST['edit'])){
    $material_name = $_POST['material_name'];
    $buy_price = $_POST['buy_price'];
    $sell_price = $_POST['sell_price'];

    $sql = "UPDATE material SET material_name = ?, buy_price = ?, sell_price = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$material_name, $buy_price, $sell_price, $id]);

    echo"<script>
    alert('แก้ไขสินค้าสำเร็จ');
    window.location='add_material.php';
    </script>";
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
</head>
<body>
    <div class="container-fluid p-3">

        <div class="card shadow rounded-4 p-4">

            <h2>แก้ไขประเภทสินค้า</h2>
            <hr>

            <div class="mb-3">

                <form method="POST">

                

                <label>ชื่อประเภทสินค้า</label>
               <input type="text" name="material_name" placeholder="ชื่อประเภทสินค้า" class="form-control" value="<?php echo $row['material_name'];?>" required>

               <label>ราคารับซื้อ</label>
               <input type="text" name="buy_price" placeholder="ราคารับซื้อ" class="form-control" value="<?php echo $row['buy_price'];?>" required>

               <label>ราคาขาย</label>
               <input type="text" name="sell_price" placeholder="ราคาขาย" class="form-control" value="<?php echo $row['sell_price'];?>" required>
                <br>
               
               <button name="edit" class="btn-solid theme-primary">แก้ไข</button>
               <a href="add_material.php" class="btn-solid theme-warning">ย้อนกลับ</a>

            </form>

            </div>
        </div>
    </div>
    
</body>
</html>