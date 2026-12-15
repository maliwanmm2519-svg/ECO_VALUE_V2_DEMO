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
<body>
    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
            <h2>ประวัติจำนวณสินค้า</h2>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ผู้ดำเนิน</th>
                        <th>ดำเนินการ</th>
                        <th>ประเภทสินค้า</th>
                        <th>จำนวณ</th>
                        <th>วันที่</th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                 $sql = "SELECT * FROM material_log";
                 $res = $conn->query($sql);
                 while($row = $res->fetch()) : ?>
                 <tr>
                    <td><?php echo $row['username'];?></td>
                    <td><?php echo $row['action'];?></td>
                    <td><?php echo $row['material_name'];?></td>
                    <td><?php echo $row['weight'];?></td>
                    <td><?php echo $row['date'];?></td>
                 </tr>
                 <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>