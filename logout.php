<?php
session_start();
$role = $_SESSION['role'] ?? '';
session_unset();
session_destroy();
if($role === 'admin'){
    header("Location:login_admin.php");
}
else{
    header("Location:login_user.php");
}
exit();
?>