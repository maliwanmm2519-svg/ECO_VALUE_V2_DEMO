<?php
include("config.php");
$sql = "DELETE FROM reports WHERE id='".$_GET['id']."'";
$res = $conn->exec($sql);
header("Location:show_report.php");
exit();
?>