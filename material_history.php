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
        <div class="mb-4">
            <h2 class="fw-bold">ประวัติการดำเนินการ</h2>
            <hr>
        </div>

        <div class="card rounded-6 p-4 mb-4" style="width: 44%;">
            <div class="d-flex gap-3">
                <a href="activity_history.php" class="btn-outline theme-primary">ประวัติโดยรวม</a>
                <a class="btn-outline theme-primary active">ประวัติจำนวณสินค้า</a>
                <a href="buy_history.php" class="btn-outline theme-primary">ประวัติการรับซื้อ</a>
                <a href="sell_history.php" class="btn-outline theme-primary">ประวัติการขาย</a>
            </div>
        </div>

        <div class="card rounded-6 p-4 mb-3">
            <input type="text" id="search" onkeyup="searchTable()" class="form-control" placeholder="ค้นหา . . . . . ">
        </div>
        <div class="card rounded-6 p-4 mb-3">
            
            <table id="myTable" class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ผู้ดำเนิน</th>
                        <th>ดำเนินการ</th>
                        <th>ประเภทสินค้า</th>
                        <th>จำนวนณ</th>
                        <th>วันที่</th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                 $sql = "SELECT * FROM material_log ORDER BY id DESC";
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
    <script>
        function searchTable(){
            let search = document.getElementById("search").value.toLowerCase();
            let rows = document.querySelectorAll("#myTable tbody tr");

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(search) ? "" : "none";
            });
        }
        </script>
</body>
</html>