<?php include("config.php");


$sql = "SELECT * FROM user WHERE role ='user' AND status = 'on' ORDER BY id ASC";
$res = $conn->query($sql);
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
            <h2>เลือกสมาชิกเพื่อรับซื้อสินค้า</h2>
            <hr>
            <input type="text" id="search" onkeyup="searchTable()" class="form-control" placeholder="ค้นหา . . . . . ">
            <hr>
            <table id="myTable" class="table table-hover text-center">
                <thread>
                    <tr>
                        <th>ID</th>
                        <th>USERNAME</th>
                        <th>FULLNAME</th>
                        <th>PHONE</th>
                        <th>POINT</th>
                        <th>MANAGE</th>
                    </tr>
                </thread>
                <tbody>
                 <?php while($row = $res->fetch()) : ?>
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['username'];?></td>
                        <td><?php echo $row['fullname'];?></td>
                        <td><?php echo $row['phone'];?></td>
                        <td><?php echo $row['point'];?></td>
                        <td>
                            <a href="buy_material.php?id=<?php echo $row['id'];?>" class="btn-outline theme-success">เลือก</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>   
                </tbody>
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