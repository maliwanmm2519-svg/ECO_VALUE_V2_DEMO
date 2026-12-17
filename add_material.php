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
    exit();
}


$sql = "SELECT COUNT(*) FROM material";
$res = $conn->query($sql);
$total_material = $res->fetchColumn();

$sql = "SELECT SUM(weight) FROM material";
$res = $conn->query($sql);
$total_weight = $res->fetchColumn();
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
    <div class="container-fluid p-4 mb-3">

        <div class="mb-4">
            <h2 class="fw-bold">จัดการสินค้า</h2>
            <hr>
        </div>

        <div class="d-flex gap-3 mb-4">
            
            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #8ac5ff">📋</div>
                        <div class="fw-bold">ประเภทสินค้า</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #1976D2"><?php echo $total_material?></h2>
                        <small class="fw-bold">ประเภท</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #1976D2; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #75ee75">⚖️</div>
                        <div class="fw-bold">จำนวณสินค้า</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #00B050"><?php echo $total_weight?></h2>
                        <small class="fw-bold">กิโลกรัม</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #00B050; height: 4px;"></div>
            </div>

    
        </div>

        

        <div class="card rounded-6 p-4 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #cae4ff">➕</div>
                <h4 class="fw-bold m-0">เพิ่มประเภทใหม่</h4>
            </div>
            <hr>

            <form action="" method="post">
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ชื่อสินค้า</label>
                        <input type="text" name="material_name" class="form-control" placeholder="กรอกชื่อสินค้า" required>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ราคารับซื้อ</label>
                        <input type="number" name="buy_price" class="form-control" min="0" step="0.01" placeholder="ราคารับซื้อ" required>
                    </div> 
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ราคาขาย</label>
                        <input type="number" name="sell_price" class="form-control" min="0" step="0.01" placeholder="ราคาขาย" required>
                    </div>               
                </div>
                <button name="add" type="submit" class="btn-solid theme-primary">+เพิ่มประเภท</button>
                <button type="reset" class="btn-solid theme-white">ล้าง</button>
                
            </form>
        </div>

        <div class="card rounded-6 p-4">
            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold m-0">รายชื่อสินค้า</h4>
            </div>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th style="width: 10%">ID</th>
                        <th style="width: 30%">ชื่อสินค้า</th>
                        <th style="width: 20%">ราคารับซื้อ</th>
                        <th style="width: 20%">ราคาขาย</th>
                        <th style="width: 20%">จำนวณ</th>
                        <th style="width: 10%">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM material ORDER BY id DESC";
                    $res = $conn->query($sql);
                    while($row = $res->fetch()) : ?>
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['material_name'];?></td>
                        <td><?php echo $row['buy_price'];?></td>
                        <td><?php echo $row['sell_price'];?></td>
                        <td><?php echo $row['weight'];?></td>
                        <td>
                            <a href="edit_material.php?id=<?php echo $row['id'];?>" class="btn-solid theme-warning">แก้ไข</a>
                            
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</body> 
</html>