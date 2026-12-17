<?php include("config.php"); ?>
<!DOCTYPE HTML>
<html>
<head>
<meta charset="UTF-8">
<style>
    @media print{
        .no-print{
            display: none !important;
        }
    }
</style>
<script>
    <?php
    $total_buy = (float)($conn->query("SELECT SUM(total) FROM buy_log")->fetchColumn() ?? 0);
    $total_sell = (float)($conn->query("SELECT SUM(total) FROM sell_log")->fetchColumn() ?? 0);
    $total_cost = (float)($conn->query("SELECT SUM(cost) FROM sell_log")->fetchColumn() ?? 0);
    $total_profit = (float)($conn->query("SELECT SUM(profit) FROM sell_log")->fetchColumn() ?? 0);
    $total_weight = (float)($conn->query("SELECT SUM(weight) FROM sell_log")->fetchColumn() ?? 0);

    $dataPoints = array(
        array("label" => "ยอดซื้อทั้งหมด", "y" => "$total_buy", "color" => "#05584a"),
        array("label" => "ยอดขายทั้งหมด", "y" => "$total_sell", "color" => "#105c7a"),
        array("label" => "ต้นทุนสินค้าที่ขาย", "y" => "$total_cost", "color" => "#199e93"),
        array("label" => "กำไรขั้นต้น", "y" => "$total_profit", "color" => "#9dcac3"),
        array("label" => "นำ้หนักรวมทั้งหมด", "y" => "$total_weight", "color" => "#5594e7"),
    );
    ?>

window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "สรุปยอดรวม ECO VALUE"
	},
	subtitles: [{
		text: "eco value system",
		fontSize: 16
	}],
	axisY: {
		label: "กก.",
	},
	data: [{
		type: "column",
		yValueFormatString: "กิโลกรัม#,##0.00",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK);?>

	}]
});
chart.render();

}
</script>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()" style="cursor: pointer">Print</button>
    </div>
<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
<script src="library/canvasjs.min.js"></script>
</body>
</html>