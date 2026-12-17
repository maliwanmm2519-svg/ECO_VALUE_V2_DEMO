<?php
include("config.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$username = $_SESSION['username'] ?? ($_SESSION['user'] ?? 'บุคคลทั่วไป');
$msg = '';

if (isset($_POST['send_report'])) {
    $category = trim($_POST['category'] ?? '');
    $sender_name = trim($_POST['sender_name'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
    $rating = trim($_POST['rating'] ?? '-');

    // รวมหมวดหมู่และระดับความเร่งด่วนไว้ในข้อความส่งแอดมิน
    $full_title = "[$category] $sender_name";
    $full_detail = $detail . "\n(ระดับความเร่งด่วน: $rating)";

    if (!empty($_FILES['report_img']['name'])) {
        $ext = pathinfo($_FILES['report_img']['name'], PATHINFO_EXTENSION);
        $new_name = "rep_" . time() . "_" . rand(100, 999) . "." . $ext;
        $target = "uploads/" . $new_name;

        if (move_uploaded_file($_FILES['report_img']['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO reports (username, sender_name, detail, img) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $full_title, $full_detail, $new_name]);
            $msg = "success";
        } else {
            $msg = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO VALUE. - ส่งรายงาน</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: #f4f5f0;
            color: #163e2a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 16px 40px 16px;
            line-height: 1.5;
        }
        .wrapper { max-width: 540px; margin: 0 auto; }

        /* ส่วนหัวสไตล์ SIPPI. */
        .top-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .brand-title { font-size: 32px; font-weight: 900; letter-spacing: 1px; color: #143d29; line-height: 1; }
        .brand-dot { display: inline-block; width: 8px; height: 8px; background-color: #8ba888; margin-left: 2px; }
        .brand-sub { font-size: 11px; font-weight: 700; letter-spacing: 2px; color: #6b7a70; margin-top: 4px; text-transform: uppercase; }
        .icon-badge {
            width: 48px; height: 48px; background-color: #e6efe8; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 24px;
        }

        /* การ์ดสีขาวขอบมน */
        .card-box {
            background: #ffffff; border-radius: 20px; padding: 20px;
            box-shadow: 0 4px 16px rgba(20, 61, 41, 0.05); margin-bottom: 16px;
        }

        /* แถบสถานะด้านบน */
        .progress-top { display: flex; justify-content: space-between; font-size: 14px; font-weight: 700; margin-bottom: 10px; }
        .progress-track { width: 100%; height: 8px; background-color: #e8ece9; border-radius: 10px; overflow: hidden; }
        .progress-fill { width: 100%; height: 100%; background: linear-gradient(90deg, #143d29, #6b9071); border-radius: 10px; }

        /* หัวข้อหลัก */
        .section-title { font-size: 24px; font-weight: 800; color: #143d29; margin-bottom: 4px; }
        .section-desc { font-size: 14px; color: #6b7a70; margin-bottom: 18px; }
        .q-title { font-size: 16px; font-weight: 700; color: #143d29; margin-bottom: 12px; }

        /* ตัวเลือกแบบกล่องกด (เหมือนในรูปที่ 1 และ 2) */
        .radio-list { display: flex; flex-direction: column; gap: 10px; }
        .radio-item {
            display: flex; align-items: center; gap: 12px; padding: 14px 16px;
            border: 1.5px solid #e2e6e3; border-radius: 14px; background: #fafbf9;
            cursor: pointer; font-size: 15px; font-weight: 500; transition: all 0.15s ease;
        }
        .radio-item input { display: none; }
        .radio-circle {
            width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid #94a3b8;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #fff;
        }
        .radio-item.active { background-color: #e6efe8; border-color: #143d29; font-weight: 700; }
        .radio-item.active .radio-circle { border-color: #143d29; }
        .radio-item.active .radio-circle::after {
            content: ""; width: 10px; height: 10px; border-radius: 50%; background-color: #143d29;
        }

        /* ช่องกรอกข้อความ & อัปโหลดรูป */
        .input-field, .textarea-field {
            width: 100%; padding: 13px 15px; border: 1.5px solid #e2e6e3; border-radius: 14px;
            background: #fafbf9; font-size: 15px; color: #143d29; font-family: inherit; outline: none;
        }
        .input-field:focus, .textarea-field:focus { border-color: #143d29; background: #ffffff; }
        .upload-box {
            border: 1.5px dashed #8ba888; border-radius: 14px; padding: 18px;
            text-align: center; background: #fafbf9; cursor: pointer; display: block;
        }

        /* ปุ่มตัวเลข 1 - 5 (เหมือนในรูปที่ 3, 4, 5) */
        .scale-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 8px; }
        .scale-btn {
            height: 46px; border: 1.5px solid #e2e6e3; border-radius: 12px; background: #f7f8f6;
            font-size: 16px; font-weight: 700; color: #143d29; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
        .scale-btn.active { background-color: #143d29; border-color: #143d29; color: #ffffff; }
        .scale-labels { display: flex; justify-content: space-between; font-size: 12px; color: #6b7a70; }

        /* ปุ่มคู่ด้านล่าง (เหมือนในรูปที่ 2) */
        .bottom-actions { display: grid; grid-template-columns: 1fr 1.3fr; gap: 12px; margin-top: 20px; }
        .btn-back {
            height: 50px; background: #ffffff; border: 1.5px solid #e2e6e3; border-radius: 14px;
            color: #143d29; font-size: 15px; font-weight: 700; text-decoration: none;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-submit {
            height: 50px; background: #143d29; border: none; border-radius: 14px;
            color: #ffffff; font-size: 15px; font-weight: 700; cursor: pointer;
        }
        .alert-box { padding: 14px; border-radius: 14px; margin-bottom: 16px; font-weight: 600; font-size: 14px; text-align: center; }
        .alert-ok { background: #dcfce7; color: #14532d; border: 1px solid #86efac; }
        .alert-err { background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5; }
    </style>
</head>
<body>
<div class="wrapper">

    <!-- หัวข้อแบรนด์ -->
    <div class="top-header">
        <div>
            <div class="brand-title">ECO VALUE<span class="brand-dot"></span></div>
            <div class="brand-sub">SMART REPORT SYSTEM</div>
        </div>
        <div class="icon-badge">♻️</div>
    </div>

    <!-- การ์ดแถบสถานะผู้ส่ง -->
    <div class="card-box" style="padding: 16px 20px;">
        <div class="progress-top">
            <span>ผู้ใช้งาน : <?= htmlspecialchars($username) ?></span>
            <span>พร้อมส่งข้อมูล</span>
        </div>
        <div class="progress-track"><div class="progress-fill"></div></div>
    </div>

    <div class="section-title">ส่งรูปภาพและรายงาน</div>
    <div class="section-desc">กรุณากรอกข้อมูลและแนบรูปภาพหลักฐานให้ครบถ้วน</div>

    <?php if ($msg === 'success'): ?>
        <div class="alert-box alert-ok">✅ ส่งรูปภาพและรายงานไปยังแอดมินเรียบร้อยแล้ว!</div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alert-box alert-err">❌ อัปโหลดรูปไม่สำเร็จ กรุณาเช็กโฟลเดอร์ uploads</div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <!-- ข้อ 1: ตัวเลือกแบบกล่องกด -->
        <div class="card-box">
            <div class="q-title">1. ประเภทเรื่องที่ต้องการแจ้ง</div>
            <div class="radio-list" id="categoryGroup">
                <label class="radio-item active" onclick="selectRadio(this)">
                    <input type="radio" name="category" value="แจ้งปัญหาการใช้งานระบบ" checked>
                    <span class="radio-circle"></span> แจ้งปัญหาการใช้งานระบบ
                </label>
                <label class="radio-item" onclick="selectRadio(this)">
                    <input type="radio" name="category" value="ส่งหลักฐาน / รูปภาพเพิ่มเติม">
                    <span class="radio-circle"></span> ส่งหลักฐาน / รูปภาพเพิ่มเติม
                </label>
                <label class="radio-item" onclick="selectRadio(this)">
                    <input type="radio" name="category" value="อื่นๆ">
                    <span class="radio-circle"></span> อื่น ๆ
                </label>
            </div>
        </div>

        <!-- ข้อ 2: หัวข้อ / ชื่อผู้ติดต่อ -->
        <div class="card-box">
            <div class="q-title">2. หัวข้อเรื่อง / ชื่อผู้ติดต่อ</div>
            <input type="text" name="sender_name" class="input-field" placeholder="พิมพ์หัวข้อหรือชื่อของคุณ..." required>
        </div>

        <!-- ข้อ 3: แนบรูปภาพ -->
        <div class="card-box">
            <div class="q-title">3. แนบรูปภาพหลักฐาน</div>
            <label class="upload-box">
                <input type="file" name="report_img" accept="image/*" required style="display: none;" onchange="previewFile(this)">
                <div id="uploadText" style="font-weight: 700; color: #143d29;">📷 คลิกเพื่อเลือกรูปภาพจากเครื่อง</div>
                <div id="fileNameText" style="font-size: 13px; color: #6b7a70; margin-top: 4px;">รองรับไฟล์ JPG, PNG</div>
            </label>
        </div>

        <!-- ข้อ 4: ระดับความเร่งด่วน (ปุ่ม 1-5 เหมือนในรูปที่ 3-5) -->
        <div class="card-box">
            <div class="q-title">4. ระดับความเร่งด่วนในการตรวจสอบ</div>
            <input type="hidden" name="rating" id="ratingInput" value="3">
            <div class="scale-row" id="scaleGroup">
                <div class="scale-btn" onclick="selectScale(this, 1)">1</div>
                <div class="scale-btn" onclick="selectScale(this, 2)">2</div>
                <div class="scale-btn active" onclick="selectScale(this, 3)">3</div>
                <div class="scale-btn" onclick="selectScale(this, 4)">4</div>
                <div class="scale-btn" onclick="selectScale(this, 5)">5</div>
            </div>
            <div class="scale-labels">
                <span>น้อยที่สุด</span>
                <span>มากที่สุด</span>
            </div>
        </div>

        <!-- ข้อ 5: รายละเอียดเพิ่มเติม -->
        <div class="card-box">
            <div class="q-title">5. รายละเอียดเพิ่มเติม</div>
            <textarea name="detail" class="textarea-field" rows="3" placeholder="อธิบายรายละเอียดที่ต้องการแจ้งแอดมิน..." required></textarea>
        </div>

        <!-- ปุ่มคู่ด้านล่าง (เหมือนในรูปที่ 2) -->
        <div class="bottom-actions">
            <a href="homepage.php" target="_top" class="btn-back">← ย้อนกลับ</a>
            <button type="submit" name="send_report" class="btn-submit">ส่งรายงาน →</button>
        </div>

    </form>
</div>

<script>
function selectRadio(el) {
    document.querySelectorAll('#categoryGroup .radio-item').forEach(item => item.classList.remove('active'));
    el.classList.add('active');
    el.querySelector('input').checked = true;
}

function selectScale(el, val) {
    document.querySelectorAll('#scaleGroup .scale-btn').forEach(btn => btn.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('ratingInput').value = val;
}

function previewFile(input) {
    if (input.files && input.files[0]) {
        document.getElementById('uploadText').textContent = "✅ เลือกรูปภาพเรียบร้อยแล้ว";
        document.getElementById('fileNameText').textContent = input.files[0].name;
    }
}
</script>
</body>
</html>
