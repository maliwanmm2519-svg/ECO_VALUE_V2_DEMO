<?php
session_start(); 
include("config.php");

$username = $_SESSION['username'];
$role = $_SESSION['role'];

if(isset($_POST['submit'])){
    $menu_name = $_POST['menu_name'];
    $menu_link = $_POST['menu_link'];

    $sql = "INSERT INTO menu_admin (menu_name, menu_link) VALUES (?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$menu_name, $menu_link]);
    

    
    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$username, $role, 'เพิ่มเมนู', $menu_name]);

    echo"<script>
    alert('เพิ่มเมนูสำเร็จ');
    window.location='manage_menu.php';
    </script>";
    exit();
}
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $sql = "SELECT * FROM menu_admin WHERE menu_id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();

    $sql = "DELETE FROM menu_admin WHERE menu_id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    
    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$username, $role, 'ลบเมนู', $row['menu_name']]);

    echo"<script>
    alert('ลบเมนูสำเร็จ');
    window.location='manage_menu.php';
    </script>";
    exit();
}

$sql = "SELECT COUNT(*) FROM menu_admin";
$res = $conn->query($sql);
$total_menu = $res->fetchColumn();

$sql = "SELECT COUNT(*) FROM menu_admin WHERE menu_status = 'on'";
$res = $conn->query($sql);
$total_on = $res->fetchColumn();

$sql = "SELECT COUNT(*) FROM menu_admin WHERE menu_status = 'off'";
$res = $conn->query($sql);
$total_off = $res->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        .icon-box{
            width: 40px;
            height: 40px;
            font-size: 24px;
        }
        .card{
            border: 1px solid white;
            box-shadow: 0 5px 15px rgba(35, 67, 88, 0.28);
        }
        
    </style>
</head>
<body>
    <div class="container-fluid p-4 mb-3">

        <div class="mb-4">
            <h2 class="fw-bold">จัดการเมนู</h2>
            <hr>
        </div>

        <div class="d-flex gap-3 mb-4">
            
            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #8ac5ff">📋</div>
                        <div class="fw-bold">เมนูทั้งหมด</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #1976D2"><?php echo $total_menu?></h2>
                        <small class="fw-bold">เมนู</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #1976D2; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #75ee75">✔️</div>
                        <div class="fw-bold">เปิดใช้งาน</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #00B050"><?php echo $total_on?></h2>
                        <small class="fw-bold">เมนู</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #00B050; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #ff8a8a">❌</div>
                        <div class="fw-bold">ปิดใช้งาน</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #EB0015"><?php echo $total_off?></h2>
                        <small class="fw-bold">เมนู</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #EB0015; height: 4px;"></div>
            </div>
                    
        </div>

        <div class="card rounded-6 p-4 mb-4" style="width: 20%;">
            <div class="d-flex gap-3">
                <a class="btn-outline theme-primary active">เมนูผู้ดูแลระบบ</a>
                <a href="manage_menu_user.php" class="btn-outline theme-primary">เมนูสมาชิก</a>
            </div>
        </div>

        <div class="card rounded-6 p-4 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #cae4ff">➕</div>
                <h4 class="fw-bold m-0">เพิ่มเมนูใหม่</h4>
            </div>
            <hr>

            <form action="" method="post">
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ชื่อเมนู</label>
                        <input type="text" name="menu_name" class="form-control" placeholder="กรอกชื่อเมนู" required>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ที่อยู่เมนู</label>
                        <input type="text" name="menu_link" class="form-control" placeholder="ที่อยู่เมนู" required>
                    </div>                
                </div>
                <button name="submit" type="submit" class="btn-solid theme-primary">+เพิ่มเมนู</button>
                <button type="reset" class="btn-solid theme-white">ล้าง</button>
                
            </form>
        </div>

        <div class="card rounded-6 p-4">
            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold m-0">รายชื่อเมนู</h4>
            </div>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th style="width: 10%">ID</th>
                        <th style="width: 30%">ชื่อเมนู</th>
                        <th style="width: 20%">ที่อยู่เมนู</th>
                        <th style="width: 20%">สถานะ</th>
                        <th style="width: 20%">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM menu_admin ORDER BY menu_id DESC";
                    $res = $conn->query($sql);
                    while($row = $res->fetch()) : ?>
                    <tr>
                        <td><?php echo $row['menu_id'];?></td>
                        <td><?php echo $row['menu_name'];?></td>
                        <td><?php echo $row['menu_link'];?></td>
                        <td><?php echo $row['menu_status'];?></td>
                        <td>
                            <a href="edit_menu.php?id=<?php echo $row['menu_id'];?>" class="btn-solid theme-warning">แก้ไข</a>
                            <a href="?delete=<?php echo $row['menu_id'];?>" class="btn-solid theme-danger" onclick="return confirm('คุณต้องการลบเมนูนี้ใช่หรือไม่')">ลบ</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</body> 
</html>