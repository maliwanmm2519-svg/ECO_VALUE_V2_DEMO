<?php include("config.php");

if(isset($_POST['add'])){
    $id = $_POST['add'];
    $weight = $_POST['weight'];

    $sql = "SELECT * FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();

    $new_weight = $row['weight'] + $weight;

    $sql = "UPDATE material SET weight = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$new_weight, $id]);

    $sql = "INSERT INTO material_log (material_name, username, action, weight) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$row['material_name'], 'admin', 'เพิ่มจำนวณ', $weight]);

    $detail = "เพิ่มจำนวณ ".$row['material_name']." จำนวณ ".$weight." กก.";

    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute(['admin', 'admin', 'เพิ่มจำนวณ', $detail]);

    echo "<script>
        alert('เพิ่มจำนวณสำเร็จ');
        window.location='manage_weight.php';
        </script>";
        exit();
}
if(isset($_POST['deduct'])){
    $id = $_POST['deduct'];
    $weight = $_POST['weight'];

    $sql = "SELECT * FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();

    if($weight > 0 && $row['weight'] >= $weight){
         
    $avg_cost = $row['cost'] / $row['weight'];
    $cost = round($weight * $avg_cost,2);

    $new_weight = $row['weight'] - $weight;
    $new_cost = $row['cost'] - $cost;

    $sql = "UPDATE material SET weight = ?, cost = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$new_weight, $new_cost, $id]);

    $sql = "INSERT INTO material_log (material_name, username, action, weight) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$row['material_name'], 'admin', 'หักจำนวณ', $weight]);

    $detail = "หักจำนวณ ".$row['material_name']." จำนวณ ".$weight." กก.";

    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute(['admin', 'admin', 'หักจำนวณ', $detail]);

    echo "<script>
        alert('หักจำนวณสำเร็จ');
        window.location='manage_weight.php';
        </script>";
        exit();
    }
    echo "<script>
        alert('หักจำนวณไม่สำเร็จ จำนวณไม่เพียงพอให้หัก');
        window.location='manage_weight.php';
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
<body>
    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
            <h2>ประวัติจำนวณสินค้า</h2>
            <hr>
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ประเภทสินค้า</th>
                        <th>น้ำหนัก</th>
                        <th>ต้นทุน</th>
                        <th style="width: 20%;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM material";
                    $res = $conn->query($sql);
                    while($row = $res->fetch()): ?>
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['material_name'];?></td>
                        <td><?php echo $row['weight'];?></td>
                        <td><?php echo $row['cost'];?></td>
                        <td>
                            <form method="post" class="d-flex gap-2">
                                <input type="number" class="form-control" name="weight" step="0.01"> 
                                <button type="submit" name="add" value="<?php echo $row['id'];?>" class="btn-outline theme-success">เพิ่ม</button>
                                <button type="submit" name="deduct" value="<?php echo $row['id'];?>" class="btn-outline theme-danger">หัก</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
</body>
</html>