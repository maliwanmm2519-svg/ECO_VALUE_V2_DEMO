<?php include("config.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<style>
    .card{
            border: 1px solid white;
            box-shadow: 0 5px 15px rgba(35, 67, 88, 0.28);
        }
</style>
<body>
    <div class="container-fluid p-4">
        <div class="card shadow rounded-4 p-4">
            <h2>ประวัติรับซื้อ</h2>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ผู้รับซื้อ</th>
                        <th>ผู้ขาย</th>
                        <th>ประเภทสินค้า</th>
                        <th>จำนวณ</th>
                        <th>ราคา</th>
                        <th>ทั้งหมด</th>
                        <th>แต้ม</th>
                        <th>วันที่</th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                 $sql = "SELECT * FROM buy_log ORDER BY id DESC";
                 $res = $conn->query($sql);
                 while($row = $res->fetch()) : ?>
                 <tr>
                    <td><?php echo $row['buyer'];?></td>
                    <td><?php echo $row['username'];?></td>
                    <td><?php echo $row['material_name'];?></td>
                    <td><?php echo $row['weight'];?></td>
                    <td><?php echo $row['price'];?></td>
                    <td><?php echo $row['total'];?></td>
                    <td><?php echo $row['point'];?></td>
                    <td><?php echo $row['date'];?></td>
                 </tr>
                 <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
            <h2>ประวัติรับขายออก</h2>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ผู้ขาย</th>
                        <th>ประเภทสินค้า</th>
                        <th>จำนวณ</th>
                        <th>ราคา</th>
                        <th>ทั้งหมด</th>
                        <th>ต้นทุน</th>
                        <th>กำไร</th>
                        <th>วันที่</th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                 $sql = "SELECT * FROM sell_log ORDER BY id DESC";
                 $res = $conn->query($sql);
                 while($row = $res->fetch()) : ?>
                 <tr>
                    <td><?php echo $row['seller'];?></td>
                    <td><?php echo $row['material_name'];?></td>
                    <td><?php echo $row['weight'];?></td>
                    <td><?php echo $row['price'];?></td>
                    <td><?php echo $row['total'];?></td>
                    <td><?php echo $row['cost'];?></td>
                    <td><?php echo $row['profit'];?></td>
                    <td><?php echo $row['date'];?></td>
                 </tr>
                 <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>