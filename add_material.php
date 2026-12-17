<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");


if(isset($_POST['add'])){
    $material_name = $_POST['material_name'];
    $buy_price = $_POST['buy_price'];
    $sell_price = $_POST['sell_price'];

    $sql = "INSERT INTO material (material_name, buy_price, sell_price) VALUES (?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$material_name, $buy_price, $sell_price]);

    echo"<script>
    alert('เพิ่มสินค้าสำเร็จ');
    window.location='add_material.php';
    </script>";
}
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
}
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

            <h2>เพิ่มประเภทสินค้า</h2>
            <hr>

            <form method="POST" class="d-flex gap-3 mb-3">
               <input type="text" name="material_name" placeholder="ชื่อประเภทสินค้า" class="form-control" required>
               <input type="text" name="buy_price" placeholder="ราคารับซื้อ" class="form-control" required>
               <input type="text" name="sell_price" placeholder="ราคาขาย" class="form-control" required>
               <button name="add" class="btn-solid theme-primary">เพิ่มสินค้า</button>
            </form>
        </div>
    </div>
    
    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
            <h2>รายชื่อสินค้า</h2>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ประเภท</th>
                        <th>จำนวณ</th>
                        <th>ราคาซื้อ</th>
                        <th>ราคาขาย</th>
                        <th style="width: 15%;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $sql = "SELECT * FROM material";
                $res = $conn->query($sql);
                while($row = $res->fetch()) : ?>
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['material_name'];?></td>
                        <td><?php echo $row['weight'];?></td>
                        <td><?php echo $row['buy_price'];?></td>
                        <td><?php echo $row['sell_price'];?></td>
                        <td>
                            <a href="edit_material.php?id=<?php echo $row['id'];?>" class="btn-solid theme-warning">แก้ไข</a>
                            <a href="?delete=<?php echo $row['id'];?>" class="btn-solid theme-danger" onclick ="return confirm('คุณต้องการลบประเภทสินค้านี้หรือ')">ลบ</a>
                        </td>
                    </tr>
                    <?php endwhile;?>    
                </tbody>
            </table>
        </div>
    </div>
    
</body>
</html>