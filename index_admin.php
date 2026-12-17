<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

$username = $_SESSION['username'];

$id = $_GET['id']?? '';

if($id == ''){
    $sql = "SELECT * FROM menu_admin WHERE menu_status = 'on' ORDER BY menu_id DESC LIMIT 1";
    $res = $conn->query($sql);
}else{
    $sql = "SELECT * FROM menu_admin WHERE menu_id = ? AND menu_status = 'on'";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
}
$row = $res->fetch();

$sql = "SELECT COUNT(*) FROM submit_user";
$res = $conn->query($sql);
$row_count = $res->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body{
            background: linear-gradient(120deg, #b7d6ff, #fff, #c4ffe2);

        }
        .glass{
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(15px);
            box-shadow: 0 5px 15px rgba(40, 82, 110, 0.26);
            border: solid 1px white;
        }
        .notification,.avatar{
            background: #95c4f3b2;
            color: #1976D2;
            width: 40px;
            height: 40px;
        }
        .sidebar a:hover,.sidebar a.active{
            background: linear-gradient(120deg, #8abdff, #6fa9ff, #87cdff);
            color: white;
        }
        .sidebar a{
            color: #242424;
            transition: 0.2s;
        }
    </style>
</head>
<body class="d-flex overflow-hidden flex-column vh-100 p-3">
    <header class="glass d-flex justify-content-between align-items-center flex-shrink-0 rounded-4 px-4 mb-4" style="height: 70px;">
        <h2 class="fw-bold m-0">
            <span style="color: #1976D2">ECO</span>
            <span style="color: #00B050">VALUE</span>
        </h2>

        <div class="d-flex align-items-center gap-3">

            <a href="submit_user.php" 
            class="d-flex notification position-relative rounded-6 text-decoration-none align-items-center justify-content-center"
            target="content" title="คำขอสมัครสมาชิก">
            
            <span style="font-size: 20px;">🔔</span>
            
            <?php if($row_count > 0): ?>
                <span class="badge rounded-pill top-0 position-absolute start-100 translate-middle" style="background: #e61919;"><?php echo $row_count ?></span>
                <?php endif; ?>
            </a>

            <div class="vr"></div>

            <div class="d-flex avatar position-relative rounded-6 text-decoration-none align-items-center justify-content-center fw-bold">A</div>

            <div>
                <div class="fw-bold"><?php echo htmlspecialchars($username);?></div>
                <small class="">ผู้ดูแลระบบ</small>
            </div>

            <a href="logout.php" class="btn-solid theme-danger">ออกจากระบบ</a>
        </div>
    </header>

    <div class="d-flex flex-grow-1 gap-3" style="min-height: 0;">
        <aside class="glass sidebar overflow-auto flex-shrink-0 rounded-4 px-4 mb-4" style="width: 230px; overflow-y: auto;">
            <center><h6 class="fw-bold mt-3">WORKSPACE</h6></center>

            <?php   $sql = "SELECT * FROM menu_admin WHERE menu_status = 'on' ORDER BY menu_id DESC";
                    $res = $conn->query($sql);
                    while($row_menu = $res->fetch()) : ?>

                    <a href="index_admin.php?id=<?php echo $row_menu['menu_id'];?>" 
                    class="d-block p-3 text-decoration-none rounded-4 mb-3
                    <?php echo $row && $row['menu_id'] == $row_menu['menu_id'] ? 'active' : '';?>">
                    <?php echo htmlspecialchars($row_menu['menu_name']);?>
                    </a>
                    
                    <?php endwhile; ?>
        </aside>

        <main class="glass flex-grow-1 overflow-hidden rounded-4" style="width: 0;">
            <iframe src="<?php echo htmlspecialchars($row['menu_link']); ?>" class="d-block h-100 w-100 border-0" title="content" name="content"></iframe>
        </main>
    </div>
</body>
</html>