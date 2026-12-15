<?php include("config.php");?>

<!DOCTYPE HTML>
<html>
<head>
<meta charset="UTF-8">
<script>
<?php
$sql = "SELECT username, point FROM user ORDER BY point DESC";
$res = $conn->query($sql);

$dataPoints = array();
while($arr = $res->fetch()){
    $dataPoints[] = array(
        "label" => $arr['username'],
        "y" => (float)$arr['point']
    );
}
?>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "GDP per Capita - 2016"
	},
	subtitles: [{
		text: "In USD",
		fontSize: 16
	}],
	axisY: {
		label: "point",
		
	},
	data: [{
		type: "column",
		yValueFormatString: "#,##0.00",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK);?>
	}]
});
chart.render();

}
</script>
</head>
<body>
<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
<script src="library/canvasjs.min.js"></script>
</body>
</html>