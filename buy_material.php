<?php 
session_start();
include("config.php");
$id = $_GET['id'];

$sql = "SELECT * FROM user WHERE id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$row_user = $res->fetch();

if(isset($_POST['calculate'])){
    $total_price = 0;
    $total_weight = 0;
    $total_point = 0;
    $all_item = [];
    
    $sql = "SELECT * FROM material ORDER BY buy_price ASC";
    $res = $conn->query($sql);
    while($row_material = $res->fetch()){

    $material_id = $row_material['id'];
    $weight = $_POST['weight'][$material_id]?? 0;
    
    if(is_numeric($weight) && $weight > 0){
       $weight = round($weight,2);
       $price = $row_material['buy_price'];
       $sum = round($weight * $price,2);

       $total_price = round($total_price + $sum,2);
       $total_weight = round($total_weight + $weight,2);
       
       $point = floor($total_price / 10) - $total_point;
       $total_point = $total_point + $point;

       $all_item[] =[
        "id" => $material_id,
        "material_name" => $row_material['material_name'],
        "weight" => $weight,
        "price" => $price,
        "total" => $sum,
        "point" => $point
       ];
    }
    }

    $_SESSION['buy_all_item'] = $all_item;
    $_SESSION['buy_total_price'] = $total_price;
    $_SESSION['buy_total_point'] = $total_point;
    $_SESSION['buy_user'] = $id;
}
if(isset($_POST['submit'])){
    if(!empty($_SESSION['buy_all_item']) && $_SESSION['buy_user'] == $id){

    $all_item = $_SESSION['buy_all_item'];
    $total_price = $_SESSION['buy_total_price'];
    $total_point = $_SESSION['buy_total_point'];

    foreach($all_item as $item){
        $material_id = $item['id'];
        $weight = $item['weight'];
        $price = $item['price'];
        $sum = $item['total'];
        $point = $item['point'];

        $sql = "UPDATE material SET weight = weight + ?, cost = cost + ? WHERE id = ?";
        $res = $conn->prepare($sql);
        $res->execute([$weight, $sum, $material_id]);

        $sql = "INSERT INTO buy_log (username, buyer, material_name, weight, price, total, point) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $res = $conn->prepare($sql);
        $res->execute([$row_user['username'], 'admin', $item['material_name'], $weight, $price, $sum, $point]);
         
    }

    $sql = "UPDATE user SET point = point + ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$total_point,$id]);

    $detail = "รับซื้อสินค้าจาก ".$row_user['username']." ยอดเงิน ".$total_price." บาท ได้รับ ".$total_point." คะแนน";

    $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute(['admin', 'admin', 'รับซื้อของเก่า', $detail]);

    unset($_SESSION['buy_all_item']);
    unset($_SESSION['buy_total_price']);
    unset($_SESSION['buy_total_point']);
    unset($_SESSION['buy_user']);

    }
    header("Location: select_user.php");
    exit();
}
if($_SERVER['REQUEST_METHOD'] == 'GET'){
    unset($_SESSION['buy_all_item']);
    unset($_SESSION['buy_total_price']);
    unset($_SESSION['buy_total_point']);
    unset($_SESSION['buy_user']);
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
            <h2>รับซื้อสินค้า</h2>
            <hr>

                <h4>รายชื่อสมาชิก</h4>
    
            <p class="fw-bold">ID       : <?php echo $row_user['id'];?></p>
            <p class="fw-bold">USERNAME : <?php echo $row_user['username'];?></p>
            <p class="fw-bold">FULLNAME : <?php echo $row_user['fullname'];?></p>
            <p class="fw-bold">PHONE : <?php echo $row_user['phone'];?></p>
            <p class="fw-bold">POINT : <?php echo $row_user['point'];?></p>
            <div class="mb-3"><a href="select_user.php" class="btn-solid theme-warning">ย้อนกลับ</a></div>
            <hr>
        </div>
    </div>

    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
                 
              <h2>รายชื่อสินค้า</h2>
            <form method="POST">

                <table class="table table-hover text-center">
                      <thead>
                        <tr>
                            <th>ID</th>
                            <th>ประเภทสินค้า</th>
                            <th>ราคา</th>
                            <th style="width: 20%;">จำนวณ</th>
                        </tr>
                      </thead>
                      
                      <tbody>
                      <?php
                      $sql = "SELECT * FROM material ORDER BY buy_price ASC";
                      $res = $conn->query($sql);
                      while($row_material = $res->fetch()) : ?>
                            <tr>
                                <td><?php echo $row_material['id']; ?></td>
                                <td><?php echo $row_material['material_name']; ?></td>
                                <td><?php echo $row_material['buy_price']; ?></td>
                                <td>
                                    <input  type="number" 
                                            name="weight[<?php echo $row_material['id']; ?>]" 
                                            class="form-control"
                                            min="0"
                                            step="0.01"
                                            value="<?php echo htmlspecialchars($_POST['weight'][$row_material['id']]?? '');?>">
                                            
                                </td>
                            </tr>
                            <?php endwhile; ?>
                      </tbody>
                </table>
                <button type="submit" class="btn-solid theme-success" name="calculate">คำนวณ</button>
                <a href="buy_material.php" class="btn-solid theme-danger">ล้าง</a>
            </form> 
        </div>
    </div>
    
    <?php if(!empty($all_item)) : ?>

        <div class="container-fluid p-3">
            <div class="card shadow rounded-4 p-4">
                <h2>สรุปรายการรับซื้อ</h2>
                <hr>

                <form method="POST">
                    <table class="table table-hover text-center">
                        <thead>
                        <tr>
                            <th>ประเภทสินค้า</th>
                            <th>น้ำหนัก</th>
                            <th>ราคา</th>
                            <th>ยอดเงิน</th>
                        </tr>
                        </thead>
                    
                    <tbody>
                      <?php foreach($all_item as $item) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['material_name']);?></td>
                            <td><?php echo number_format($item['weight']);?></td>
                            <td><?php echo number_format($item['price']);?></td>
                            <td><?php echo number_format($item['total']);?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    </table>
                    <hr>
                    <div class="row text-center mb-3">

                        <div class="col-md-4">
                            <h5>น้ำหนักรวม</h5>
                            <h3><?php echo number_format($total_weight,2); ?></h3>
                        </div>

                        <div class="col-md-4">
                            <h5>ยอดเงินทั้งหมด</h5>
                            <h3><?php echo number_format($total_price,2); ?></h3>
                        </div>
                        
                        <div class="col-md-4">
                            <h5>คะแนนทีได้รับ</h5>
                            <h3><?php echo ($total_point); ?></h3>
                        </div>

                    </div>

                    <button type="submit" name="submit" class="btn-solid theme-success">ยืนยัน</button>
                    <a href="?id=<?php echo $id;?>" class="btn-solid theme-danger">ยกเลิก</a>

                </form>
            </div>
        </div>
        <?php endif; ?>
</body>
</html>