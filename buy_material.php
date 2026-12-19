<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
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
    $all_item[] = [];
    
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
</head>
<body>
    <div class="container-fluid p-3">
        <div class="mb-4">
            <h2 class="fw-bold">รับซื้อสินค้า</h2>
            <hr>
        </div>

        <div class="card rounded-6 p-4 mb-3">
                <h4 class="fw-bold">รายชื่อสมาชิก</h4>
                <div class="d-flex gap-3 mb-3">
                    <div class="form-control" style="width: 45%;"><?php echo $row_user['username'];?></div>
                    <div class="form-control" style="width: 45%;"><?php echo $row_user['fullname'];?></div>
                    <div class="form-control" style="width: 10%;"><?php echo $row_user['point'];?></div>
                </div>
        </div>
    </div>

    <div class="container-fluid p-3 mb-3">
        <div class="card rounded-6 p-4">
            
              <h4 class="fw-bold">รายชื่อสินค้า</h4>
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

                 
            <div class="d-flex align-items-center flex-column gap-3 mt-3">
                    <button type="submit" class="btn-solid theme-primary" name="calculate" style="width: 30%;">คำนวณ</button>
                    <a href="buy_material.php" class="btn-solid theme-danger" style="width: 30%;">ล้าง</a>
            </div>
            
                
            </form> 
        </div>
    </div>
    
    <?php if(!empty($all_item)) : ?>

        <div class="container-fluid p-3 mb-3">
            <div class="card rounded-6 p-4">
                <h4 class="fw-bold">สรุปรายการรับซื้อ</h4>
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

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #ff8a8a">⚖️</div>
                        <div class="fw-bold">น้ำหนักรวม</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #EB0015"><?php echo number_format($total_weight,2);?></h2>
                        <small class="fw-bold">กิโลกรัม</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #EB0015; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #61acf7">💵</div>
                        <div class="fw-bold">จำนวนเงินทั้งหมด</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #1976D2"><?php echo number_format($total_price,2);?></h2>
                        <small class="fw-bold">บาท</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #1976D2; height: 4px;"></div>
            </div>
                        
            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #6affad">🪙</div>
                        <div class="fw-bold">แต้มที่ได้รับ</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #00B050"><?php echo number_format($total_point);?></h2>
                        <small class="fw-bold">คะแนน</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #00B050; height: 4px;"></div>
            </div>

                    <div class="mt-4">
                        <button type="submit" name="submit" class="btn-solid theme-success" style="width: 30%;">ยืนยัน</button>
                    </div>

                    <div class="mt-2">
                        <a href="?id=<?php echo $id;?>" class="btn-solid theme-danger" style="width: 30%;">ยกเลิก</a>
                    </div>
                    

                </form>
            </div>
        </div>
        <?php endif; ?>
</body>
</html>
