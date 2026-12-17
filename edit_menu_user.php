<?php
session_start(); 
include("config.php");

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$id = $_GET['id'];

$sql = "SELECT * FROM menu_user WHERE menu_id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$row = $res->fetch();

if(isset($_POST['edit'])){
    $menu_name = $_POST['menu_name'];
    $menu_link = $_POST['menu_link'];
    $menu_status = $_POST['menu_status'];

    $sql = "UPDATE menu_user SET menu_name = ?, menu_link = ?, menu_status = ? WHERE menu_id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$menu_name, $menu_link, $menu_status, $id]);

    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$username, $role, 'แก้ไขเมนู', $menu_name]);
    
    echo"<script>
    alert('แก้ไขเมนูสำเร็จ');
    window.location='manage_menu_user.php';
    </script>";
    exit();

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
<body>
    <div class="container-fluid p-4">

        <div class="card rounded-6 p-4 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #ffef63">✏️</div>
                <h4 class="fw-bold m-0">แก้ไขข้อมูลเมนู</h4>
            </div>
            <hr>

            <form action="" method="post">
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ชื่อเมนู</label>
                        <input type="text" name="menu_name" class="form-control" placeholder="กรอกชื่อเมนู" value="<?php echo $row['menu_name'];?>" required>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">ที่อยู่เมนู</label>
                        <input type="text" name="menu_link" class="form-control" placeholder="ที่อยู่เมนู" value="<?php echo $row['menu_link'];?>" required>
                    </div>            
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width: 0; flex: 1;">
                        <label class="fw-bold">สถานะการใช้งาน</label>
                        <select name="menu_status" class="form-control">
                            <option value="on" <?php if($row['menu_status'] == 'on') echo 'selected';?>> เปิดใช้งาน </option>
                            <option value="off" <?php if($row['menu_status'] == 'off') echo 'selected';?>> ปิดใช้งาน </option>
                        </select>
                    </div>
                </div>
                <button name="edit" type="submit" class="btn-solid theme-primary">บันทึกการแก้ไข</button>
                <button type="reset" class="btn-solid theme-white">คืนค่าเดิม</button>
                <a href="manage_menu_user.php" class="btn-solid theme-danger">ย้อนกลับ</a>
                
            </form>
        </div>
    </div>    
</body>
</html>