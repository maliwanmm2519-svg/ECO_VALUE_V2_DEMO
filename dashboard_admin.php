<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

$sql = "SELECT SUM(total) FROM buy_log";
$res = $conn->query($sql);
$total_buy = $res->fetchColumn();

$sql = "SELECT SUM(total) FROM sell_log";
$res = $conn->query($sql);
$total_sell = $res->fetchColumn();

$sql = "SELECT SUM(cost) FROM sell_log";
$res = $conn->query($sql);
$total_cost = $res->fetchColumn();

$sql = "SELECT SUM(profit) FROM sell_log";
$res = $conn->query($sql);
$total_profit = $res->fetchColumn();

$sql = "SELECT SUM(weight) FROM material";
$res = $conn->query($sql);
$total_weight = $res->fetchColumn();

$sql = "SELECT COUNT(*) FROM user WHERE role = 'user'";
$res = $conn->query($sql);
$total_user = $res->fetchColumn();

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid p-3">
        <div class="card shadow rounded-4 p-4">
            <h2>สรุปข้อมูลธุรกิจ</h2>
            <hr>
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>ยอดรับซื้อทั้งหมด</h5>
                        <h2><?php echo number_format($total_buy ?? 0,2);?> บาท</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>ยอดขายทั้งหมด</h5>
                        <h2><?php echo number_format($total_sell ?? 0,2);?> บาท</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>ต้นทุนสินค้าที่ขาย</h5>
                        <h2><?php echo number_format($total_cost ?? 0,2);?> บาท</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>กำไรขั้นต้น</h5>
                        <h2><?php echo number_format($total_profit ?? 0,2);?> บาท</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>น้ำหนักสินค้าคงเหลือ</h5>
                        <h2><?php echo number_format($total_weight ?? 0,2);?> กก.</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow rounded-4 p-4">
                        <h5>จำนวนสมาชิกทั้งหมด</h5>
                        <h2><?php echo $total_user;?> คน</h2>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>