<?php 

include("config.php");

$id = $_GET['id']?? '';

if($id == ''){
    $sql = "SELECT * FROM menu_admin WHERE menu_status = 'on' ORDER BY menu_id ASC LIMIT 1";
    $res = $conn->query($sql);
}else{
    $sql = "SELECT * FROM menu_admin WHERE menu_id = ? AND menu_status = 'on'";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
}
$row = $res->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index_admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        .glass,.card{
            background: rgb(250, 250, 250);
            backdrop-filter: blur(20px);
            border: 1px solid rgb(250, 250, 250);
            box-shadow: 0px 3px 10px rgb(170, 170, 170);
        }
        .sidebar a:hover,.sidebar a.active{
            background-color: #006efdf8;
        }
        
    </style>
</head>
<body class="d-flex p-3 flex-column vh-100 w-100 overflow-hidden" style="background: linear-gradient(20deg, #8fffff, #fdf7f7, #c6dfff);">

    <header class="glass p-3 d-flex justify-content-between align-items-center px-3 flex-shrink-0 rounded-4 mb-3" style="height: 65px;">

        <h2 class="m-0">ECO VALUE</h2>

        <div class="d-flex align-items-center gap-3">

            <span>Admin</span>

            <a href="logout.php" class="btn-solid theme-danger">ออกจากระบบ</a>

        </div>

    </header>

    <div class="d-flex flex-grow-1 gap-3" style="min-height: 0;">

        <aside class="glass sidebar p-3 rounded-4" style="width: 230px; overflow-y: auto;">
            <hr>
                <center>
                    <h6 class="fw-bold">WORKSPACE</h6>
                </center>

            <hr>
                <?php
                $sql = "SELECT * FROM menu_admin WHERE menu_status = 'on' ORDER BY menu_id ASC";
                $res = $conn->query($sql);
                while($arr = $res->fetch()) : ?>


                <a href="index_admin.php?id=<?php echo $arr['menu_id']; ?>" 
                class="d-block p-2 mb-2 rounded-4 text-decoration-none <?php echo ($row && $row['menu_id'] == $arr['menu_id']) ? 'active' : '';?>"
                style="color: #000000"><?php echo $arr['menu_name'];?></a>

            </hr>
                <?php endwhile; ?>
        </aside>

        <main class="card bg-white rounded-4 flex-grow-1 overflow-hidden" style="min-width: 0;">

            <iframe 
            src="<?php echo $row['menu_link'];?>" 
            class="d-block w-100 h-100" 
            title="content">
            </iframe>

        </main>
    </div>
</body>
</html>