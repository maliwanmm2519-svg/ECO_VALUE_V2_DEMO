<?php
session_start();
include("config.php");
if(isset($_POST['add_report'])){
    $name = $_POST['name'];
    $detail = $_POST['detail'];
    $img = $_FILES['img']['name'];
   
    move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);

    $stmt = $conn->prepare("INSERT INTO reports(name, detail, img, date)
                          VALUES(?, ?, ?, NOW())");
    $stmt->execute([$name, $detail, $img]);

    echo "<script>alert('บันทึกข้อมูลการเพิ่มโปรโมชั่นสำเร็จ');
    window.location='report.php';
    </script>";
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงาน</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body { background: transparent; padding: 20px 0; }
        .report-box {
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            border-top: 6px solid #1e4d8a;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            padding: 28px;
            height: 80vh;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="report-box">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <h4 class="fw-bold mb-0" style="color: #1e4d8a; font-size: 40px;">รายงานปัญหา</h4>
        </div>
        <p class="text-muted small mb-3">แนบรูปภาพหลักฐานและรายละเอียดปัญหาในการใช้งานระบบ</p>
        <br>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label fw-bold"></label>
                <input type="text" name="name" class="form-control" placeholder="ชื่อ-สกุล" required>
            </div><br>

            <div class="mb-3">
                <label for="img" class="form-label fw-bold">แนบรูปภาพ</label>
                <input type="file" name="img" class="form-control" required>
            </div><br>

            <div class="mb-3">
                <label for="detail" class="form-label fw-bold"></label>
                <textarea name="detail" class="form-control" rows="3" placeholder="รายละเอียดเพิ่มการรายงาน" required></textarea>
            </div><br>

            <input type="submit" name="add_report" class="btn-solid fw-bold py-2" style="background-color: #307286; color: #fff;" value="ยืนยันการส่ง">
            </button>
        </form>
    </div>
</div>

</body>
</html>
