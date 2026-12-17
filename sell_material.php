<?php
session_start();
include("config.php");


if(isset($_POST['calculate'])){

    $total_price = 0;
    $total_weight = 0;
    $total_cost = 0;
    $total_profit = 0;
    $all_item = [];

    $sql = "SELECT * FROM material ORDER BY sell_price ASC";
    $res = $conn->query($sql);

    while($row_material = $res->fetch()){

        $material_id = $row_material['id'];
        $weight = $_POST['weight'][$material_id] ?? 0;

        if(is_numeric($weight) && $weight >= 0.01){

            $weight = round($weight,2);

            if($weight > $row_material['weight']){
                echo "<script>alert('น้ำหนักไม่เพียงพอ');window.location='sell_material.php';</script>";
                exit();
            }

            $price = $row_material['sell_price'];
            $sum = round($weight * $price,2);

            $avg_cost = $row_material['cost'] / $row_material['weight'];
            $cost = round($weight * $avg_cost,2);
            $profit = round($sum - $cost,2);

            $total_price = round($total_price + $sum,2);
            $total_weight = round($total_weight + $weight,2);
            $total_cost = round($total_cost + $cost,2);
            $total_profit = round($total_profit + $profit,2);

            $all_item[] = [
                "id" => $material_id,
                "material_name" => $row_material['material_name'],
                "weight" => $weight,
                "price" => $price,
                "total" => $sum,
                "cost" => $cost,
                "profit" => $profit
            ];

        }

    }

    
    $_SESSION['sell_all_item'] = $all_item;
    $_SESSION['sell_total_price'] = $total_price;
    $_SESSION['sell_total_cost'] = $total_cost;
    $_SESSION['sell_total_profit'] = $total_profit;

}


if(isset($_POST['submit'])){

    if(!empty($_SESSION['sell_all_item'])){

        $all_item = $_SESSION['sell_all_item'];
        $total_price = $_SESSION['sell_total_price'];
        $total_cost = $_SESSION['sell_total_cost'];
        $total_profit = $_SESSION['sell_total_profit'];

        foreach($all_item as $item){

            $material_id = $item['id'];
            $weight = $item['weight'];
            $price = $item['price'];
            $sum = $item['total'];
            $cost = $item['cost'];
            $profit = $item['profit'];

           
            $sql = "UPDATE material SET weight = weight - ?, cost = cost - ? WHERE id = ?";
            $res = $conn->prepare($sql);
            $res->execute([$weight,$cost,$material_id]);

            
            $sql = "INSERT INTO sell_log (seller, material_name, weight, price, total, cost, profit) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $res = $conn->prepare($sql);
            $res->execute(['admin',$item['material_name'],$weight,$price,$sum,$cost,$profit]);

        }

        
        $detail = "ขายของเก่า ยอดเงิน ".$total_price." บาท ต้นทุน ".$total_cost." บาท กำไร ".$total_profit." บาท";

        $sql = "INSERT INTO activity_log (username, role, action, detail) VALUES (?, ?, ?, ?)";
        $res = $conn->prepare($sql);
        $res->execute(['admin','admin','ขายของเก่า',$detail]);

   
        unset($_SESSION['sell_all_item']);
        unset($_SESSION['sell_total_price']);
        unset($_SESSION['sell_total_cost']);
        unset($_SESSION['sell_total_profit']);

    }

    header("Location: sell_material.php");
    exit();

}


if($_SERVER['REQUEST_METHOD'] == 'GET'){

    unset($_SESSION['sell_all_item']);
    unset($_SESSION['sell_total_price']);
    unset($_SESSION['sell_total_cost']);
    unset($_SESSION['sell_total_profit']);

}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ขายสินค้า</title>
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

    <div class="container-fluid p-4">
        <div class="mb-3">
            <h2 class="fw-bold">ขายสินค้า</h2>
            <hr>
        </div>
        <div class="card shadow rounded-6 p-4">

            <h4 class="fw-bold">เลือกประเภทสินค้าที่ต้องการขาย</h4>
            <hr>
            <form method="POST">

                <table class="table table-hover text-center">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ประเภทสินค้า</th>
                            <th>น้ำหนักคงเหลือ</th>
                            <th>ราคา</th>
                            <th style="width: 20%;">น้ำหนักที่ขาย</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $sql = "SELECT * FROM material ORDER BY sell_price ASC";
                        $res = $conn->query($sql);

                        while($row_material = $res->fetch()):
                        ?>

                        <tr>

                            <td><?php echo $row_material['id']; ?></td>

                            <td><?php echo htmlspecialchars($row_material['material_name']); ?></td>

                            <td><?php echo $row_material['weight']; ?></td>

                            <td><?php echo $row_material['sell_price']; ?></td>

                            <td>
                                <input type="number"
                                    name="weight[<?php echo $row_material['id']; ?>]"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="<?php echo htmlspecialchars($_POST['weight'][$row_material['id']] ?? ''); ?>">
                            </td>

                        </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>
                
            <div class="d-flex align-items-center flex-column gap-3 mb-3 mt-4">
                <button type="submit" name="calculate" class="btn-solid theme-success" style="width: 25%;">คำนวณ</button>
                <a href="sell_material.php" class="btn-solid theme-danger" style="width: 25%;">ล้าง</a>
            </div>


            </form>

        </div>
    </div>

    <?php if(!empty($all_item)): ?>

    <div class="container-fluid p-3">
        <div class="card shadow rounded-6 p-4">

            <h2>สรุปรายการขาย</h2>
            <hr>

            <form method="POST">

                <table class="table table-hover text-center">

                    <thead>
                        <tr>
                            <th>ประเภทสินค้า</th>
                            <th>น้ำหนัก</th>
                            <th>ราคา</th>
                            <th>ยอดเงิน</th>
                            <th>ต้นทุน</th>
                            <th>กำไร</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($all_item as $item): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($item['material_name']); ?></td>

                            <td><?php echo number_format($item['weight'],2); ?></td>

                            <td><?php echo number_format($item['price'],2); ?></td>

                            <td><?php echo number_format($item['total'],2); ?></td>

                            <td><?php echo number_format($item['cost'],2); ?></td>

                            <td><?php echo number_format($item['profit'],2); ?></td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <hr>

                <div class="row text-center mb-3">

            <div class="card rounded-6 p-4 mt-3"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #EB0015">⚖️</div>
                        <div class="fw-bold">จำนวนสินค้า</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #EB0015"><?php echo number_format($total_weight,2); ?></h2>
                        <small class="fw-bold">กิโลกรัม</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #EB0015; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #1976D2">💰</div>
                        <div class="fw-bold">จำนวนเงิน</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #1976D2"><?php echo number_format($total_price,2); ?></h2>
                        <small class="fw-bold">บาท</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #1976D2; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #00B050">🪙</div>
                        <div class="fw-bold">ต้นทุน</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #00B050"><?php echo number_format($total_cost,2);?></h2>
                        <small class="fw-bold">บาท</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #00B050; height: 4px;"></div>
            </div>

            <div class="card rounded-6 p-4"  style="flex: 1;">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box rounded-3 d-flex align-items-center justify-content-center" style="background: #FFC71F">💵</div>
                        <div class="fw-bold">กำไรที่ได้รับ</div>
                    </div>

                    <div class="text-center" style="margin-right: 30px;">
                        <h2 class="fw-bold" style="color: #FFC71F"><?php echo number_format($total_profit,2);?></h2>
                        <small class="fw-bold">บาท</small>
                    </div>

                </div>

                <div class="rounded-pill" style="background: #FFC71F; height: 4px;"></div>
            </div>

                </div>

            <div class="d-flex flex-column align-items-center gap-3 mt-4">
                <button type="submit" name="submit" class="btn-solid theme-success" style="width: 25%;">ยืนยัน</button>
                <a href="sell_material.php" class="btn-solid theme-danger" style="width: 25%;">ยกเลิก</a>
            </div>

            </form>

        </div>
    </div>

    <?php endif; ?>

</body>
</html>