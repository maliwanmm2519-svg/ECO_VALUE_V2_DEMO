<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    $filename = "users_data_" . date('Y-m-d') . ".csv";
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    $output = fopen("php://output", "w");
    // ใส่ UTF-8 BOM ป้องกันภาษาไทยเพี้ยนใน Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // หัวตารางในไฟล์ Excel
    fputcsv($output, ['ID', 'Username', 'Password', 'ชื่อ-สกุล', 'อีเมล', 'เบอร์โทร', 'Point', 'วันที่สมัคร']);

    $sql_export = "SELECT * FROM user ORDER BY id ASC";
    $res_export = $conn->query($sql_export);
    while ($row_ex = $res_export->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $row_ex['id'],
            $row_ex['username'],
            $row_ex['password'],
            $row_ex['fullname'],
            $row_ex['email'],
            // ใส่ ="..." เพื่อบังคับให้ Excel แสดงเลข 0 นำหน้าเบอร์โทรครบทุกตัว
            '="' . $row_ex['phone'] . '"',
            $row_ex['point'] ?? 0,
            $row_ex['date']
        ]);
    }
    fclose($output);
    exit();
}


if(isset($_POST['add_user'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $point = trim($_POST['point']);

    if($password !== $confirm_password){
        echo "<script>alert('รหัสผ่านไม่ตรงกันกรุณากรอกรหัสผ่านใหม่อีกครั้ง');
        window.history.back();
        </script>";
        exit();
    }

    $chk_user = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $chk_user->execute([$username]);

    $chk_submit = $conn->prepare("SELECT * FROM submit_user WHERE username = ?");
    $chk_submit->execute([$username]);

    if($chk_user->fetch() || $chk_submit->fetch()){
        echo "<script>alert('ชื่อผู้ใช้นี้มีคนใช้เเล้ว หรือได้ทำการสมัครสมาชิกมาเเล้ว กรุณาตรวจสอบความถูกต้องของข้อมูล เเละลองใหม่อีกครั้งในชื่ออื่น');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO user(username, password, fullname, email, phone, point, date)
                          VALUES(?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$username, $password, $fullname, $email, $phone, $point]);

    echo "<script>alert('บันทึกข้อมูลการเพิ่มสมาชิกสำเร็จ กรุณาตรวจสอบข้อมูลอีกครั้งเพื่อความถูกต้อง');
    window.location='index_admin.php?page=add_user.php';
    </script>";
    exit();
}
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM user WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    
    echo"<script>
    alert('ลบสำเร็จ');
    window.location='add_user.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกใหม่</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
  

        body{
            background: #fff;
            color: #000;
        }
        .card-box{

        }
        .logo{
            margin-bottom: 25px;
            font-size: 55px;
            color: #ffffff;
            text-shadow: 0 2px 4px #000000;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
            margin-left: 12%;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #05c595;
            color: #fff;
        }
        .btn-anim:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>
    <div class="row justify-content-center">
    <div class="container-fluid">
            <div class="card-box">
                <div class="md-9">

                <form action="" method="POST">
                
                <center>
                <div class="mb-4">
                    <label for="username" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="username" placeholder="&nbsp; กรอกชื่อผู้ใช้ (Username)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="password" class="form-control" name="password" placeholder=" &nbsp;กรอกรหัสผ่าน (Password)" 
                        pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" title="รหัสผ่านต้องมีไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="confirm_password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="password" class="form-control" name="confirm_password" placeholder="&nbsp; ยืนยันรหัสผ่าน (confirm_password)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="fullname" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="fullname" placeholder="&nbsp; กรอก ชื่อ-สกุล (Fullname)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="email" placeholder="&nbsp; กรอกอีเมล (Email)" required>
                    </div>
                </div><br>

                <div class="mb-4">
                    <label for="phone" class="col-2 col-form-label"></label>
                    <div class="col-10">
                        <input type="text" class="form-control" name="phone" placeholder="&nbsp; เบอร์โทร (Phone-number)" required>
                    </div>
                </div><br>
            </center>
             <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                        <input type="submit" class="btn-solid btn-anim" name="add_user" style="background: #e4e4e4;" value="ยืนยัน">&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                </div>
            </form>
            <hr>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>ชื่อ-สกุล</th>
                        <th>อีเมล</th>
                        <th>เบอร์โทร</th>
                        <th>Point</th>
                        <th>Date</th>
                        <th>Manage</th>
                    </tr>
                </thead>

                <?php
                $sql = "SELECT * FROM user";
                $res = $conn->query($sql);
                while($arr = $res->fetch()){
                    ?>
                    <tbody>
                        <tr>
                            <td><?php echo $arr['id'];?></td>
                            <td><?php echo $arr['username'];?></td>
                            <td><?php echo $arr['password'];?></td>
                            <td><?php echo $arr['fullname'];?></td>
                            <td><?php echo $arr['email'];?></td>
                            <td><?php echo $arr['phone'];?></td>
                            <td><?php echo $arr['point'];?></td>
                            <td><?php echo $arr['date'];?></td>
                            <td><a href="?delete=<?php echo $arr['id'];?>" 
                            class="btn-solid btn-sm theme-danger" onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลบัญชีผู้ใช้รายนี้หรือไม่!');">Delete</a>
                            <a href="edit_user_admin.php?id=<?php echo $arr['id'];?>"
                            class="btn-solid btn-sm theme-warning">Edit</a></td>
                        </tr>
                    </tbody>
                 <?php
                }
                ?>
            </table>

                </div>
            </div>
        </div>
    </div>
</body>
</html>