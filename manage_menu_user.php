<?php include("config.php");



if(isset($_POST['submit'])){
    $menu_name = $_POST['menu_name'];
    $menu_link = $_POST['menu_link'];

    $sql = "INSERT INTO menu_user (menu_name, menu_link) VALUES (?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$menu_name, $menu_link]);

    echo"<script>
    alert('เพิ่มเมนูสำเร็จ');
    window.location='manage_menu_user.php';
    </script>";
}
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM menu_user WHERE menu_id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);

    echo"<script>
    alert('ลบเมนูสำเร็จ');
    window.location='manage_menu_user.php';
    </script>";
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

        <div class="card shadow p-4 rounded-4">
            <h2>จัดการเมนู</h2>
            <hr>
             
            <form method="POST">

            <div class="mb-3">
                <label>ชื่อเมนู</label>
                <input type="text" name="menu_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ที่อยู่เมนู</label>
                <input type="text" name="menu_link" class="form-control" required>
            </div>  

            <button type="submit" name="submit" class="btn-solid theme-primary">เพิ่มเมนู</button>
            <button type="reset" class="btn-solid theme-danger">ล้าง</button>
            </form>          
        </div>
    </div>
    

    <div class="container-fluid p-3">
    <div class="card shadow p-4 rounded-4">
        <h2>รายชื่อเมนู</h2>
        <hr>
            <table class="table table-hover text-center">
                <thread>
                    <tr>
                        <th>ID</th>
                        <th>ชื่อเมนู</th>
                        <th>ที่อยู่เมนู</th>
                        <th>สถานะ</th>
                        <th>จัดการ</th>
                    </tr>
                </thread>
                <tbody>
                 <?php 
                $sql = "SELECT * FROM menu_user ORDER BY menu_id ASC";
                $res =$conn->query($sql);
                while($row = $res->fetch()) : ?>
                   <tr>
                       <td><?php echo $row['menu_id'];?></td>
                       <td><?php echo $row['menu_name'];?></td>
                       <td><?php echo $row['menu_link'];?></td>
                       <td><?php echo $row['menu_status'];?></td>
                       <td>
                        <a href="edit_menu_user.php?id=<?php echo $row['menu_id']; ?>" class="btn-solid theme-warning">แก้ไข</a>
                        <a href="?delete=<?php echo $row['menu_id']; ?>" class="btn-solid theme-danger" onclick="return confirm('คุณต้องการลบเมนูนี้ใช่หรือไม่')">ลบ</a>

                       </td>
                   </tr>
                   <?php endwhile; ?>   
                </tbody>
            </table>
        </hr>
    </div>        
    </div>
</body> 
</html>