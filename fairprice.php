<?php
session_start();

$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

/* ===== GET SELECTED CROP ===== */
$selectedCrop = "";
$prices = null;

if(isset($_GET['crop_id']) && $_GET['crop_id'] != ""){
    $selectedCrop = (int)$_GET['crop_id'];

    $prices = mysqli_query($conn,"
        SELECT c.crop_name, p.price_per_unit, p.price_date
        FROM prices p
        JOIN crops c ON p.crop_id = c.crop_id
        WHERE p.status_id = 2
          AND p.farmer_id IS NULL
          AND p.trader_id IS NULL
          AND c.crop_id = $selectedCrop
          AND p.price_date = (
              SELECT MAX(p2.price_date)
              FROM prices p2
              WHERE p2.crop_id = p.crop_id
                AND p2.status_id = 2
                AND p2.farmer_id IS NULL
                AND p2.trader_id IS NULL
          )
    ");
}

$crops = mysqli_query($conn,"SELECT crop_id, crop_name FROM crops ORDER BY crop_name");
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>ন্যায্য বাজারদর | BSAMS</title>

<style>
*{box-sizing:border-box}
body{
margin:0;
font-family:"Segoe UI",sans-serif;
background:linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
url("price_bg.png") center/cover fixed;
color:#fff;
}

/* HEADER */
.header{
background:rgba(0,0,0,0.6);
backdrop-filter:blur(10px);
padding:15px 0;
}
.header-inner{
max-width:1200px;
margin:auto;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 20px;
}
.logo-area{
display:flex;
align-items:center;
gap:12px;
}
.logo-area img{
height:50px;
width:50px;
border-radius:50%;
}
.header-buttons a{
margin-left:10px;
padding:8px 14px;
border-radius:8px;
text-decoration:none;
font-weight:600;
transition:.3s;
}
.back-btn{
background:rgba(255,255,255,0.2);
color:#fff;
}
.back-btn:hover{background:rgba(255,255,255,0.35);}
.login-btn{
background:#00c853;
color:#fff;
}
.login-btn:hover{background:#00a843;}

/* MAIN */
.container{
max-width:1200px;
margin:40px auto;
padding:0 20px;
}
.top-grid{
display:grid;
grid-template-columns:2fr 1fr;
gap:25px;
}

/* GLASS CARD */
.card{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(15px);
border-radius:18px;
padding:25px;
box-shadow:0 15px 40px rgba(0,0,0,.4);
transition:.3s;
}
.card:hover{
transform:translateY(-5px);
box-shadow:0 20px 50px rgba(0,0,0,.6);
}

h3{margin-top:0;color:#fff}

/* SEARCH */
select{
padding:10px;
border-radius:8px;
border:none;
min-width:220px;
background:rgba(255,255,255,0.85);
}
button{
padding:10px 18px;
background:#00c853;
color:#fff;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:600;
margin-top:10px;
}
button:hover{background:#00a843}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:15px;
color:#fff;
}
th,td{
padding:12px;
text-align:center;
}
th{background:rgba(255,255,255,0.2);}
tr{border-bottom:1px solid rgba(255,255,255,0.2);}
.price{
font-weight:700;
color:#00ffae;
}

/* INFO BOX */
.info-box ul{
padding-left:18px;
}
.info-box li{
margin:10px 0;
font-size:14px;
}

/* REPORT */
.report{
margin-top:40px;
}
.report-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:15px;
}
.report a{
background:rgba(255,255,255,0.2);
backdrop-filter:blur(10px);
border-radius:12px;
padding:16px;
text-align:center;
text-decoration:none;
color:#fff;
font-weight:600;
transition:.3s;
}
.report a:hover{
background:rgba(255,255,255,0.35);
}

/* FOOTER */
.footer{
text-align:center;
margin:40px 0 20px;
font-size:13px;
color:#ddd;
}
.icon-btn{
    padding:10px;
    background:rgba(255,255,255,0.2);
    border-radius:50%;
    color:#fff;
    font-size:18px;
}

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-inner">
        <div class="logo-area">
            <img src="1.jpg">
            <h2>বাংলাদেশ স্মার্ট এগ্রিকালচার</h2>
        </div>

        <div class="header-buttons">
            <a href="index.php" class="back-btn">
    <i class="fa-solid fa-house"></i> হোম
</a>


            <?php if(isset($_SESSION['user_id'])){ ?>
                <a href="farmer.php" class="login-btn">
    <i class="fa-solid fa-gauge-high"></i> ড্যাশবোর্ড
</a>

            <?php } else { ?>
               <a href="login.php" class="login-btn">
    <i class="fa-solid fa-right-to-bracket"></i> লগইন
</a>

            <?php } ?>
        </div>
    </div>
</div>

<div class="container">

<div class="top-grid">

<!-- LEFT CARD -->
<div class="card">
    <h3>📊 বাংলাদেশের ন্যায্য বাজারদর</h3>

    <form method="GET">
        <select name="crop_id" required>
            <option value="">ফসল নির্বাচন করুন</option>
            <?php while($c=mysqli_fetch_assoc($crops)){ ?>
                <option value="<?= $c['crop_id']; ?>" 
                <?= ($selectedCrop==$c['crop_id'])?'selected':''; ?>>
                <?= $c['crop_name']; ?>
                </option>
            <?php } ?>
        </select>
        <br>
        <button type="submit">সার্চ করুন</button>
    </form>

    <table>
        <tr>
            <th>ফসল</th>
            <th>দাম</th>
            <th>হালনাগাদ</th>
        </tr>

        <?php if($prices){ ?>
            <?php if(mysqli_num_rows($prices)>0){ ?>
                <?php while($row=mysqli_fetch_assoc($prices)){ ?>
                <tr>
                    <td><?= $row['crop_name']; ?></td>
                    <td class="price"><?= $row['price_per_unit']; ?> ৳</td>
                    <td><?= date("d M Y",strtotime($row['price_date'])); ?></td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="3">এই ফসলের কোনো সরকারি দাম নেই</td></tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="3">ফসল নির্বাচন করে সার্চ করুন</td></tr>
        <?php } ?>
    </table>
</div>

<!-- RIGHT INFO CARD -->
<div class="card info-box">
    <h3>ℹ️ তথ্য ও নির্দেশনা</h3>
    <ul>
        <li>সরকার নির্ধারিত দামের বেশি নেওয়া আইনত দণ্ডনীয়</li>
        <li>অস্বাভাবিক দাম দেখলে রিপোর্ট করুন</li>
        <li>সরকারি তথ্যের জন্য krishi.gov.bd দেখুন</li>
    </ul>
</div>

</div>

<!-- REPORT SECTION -->
<div class="report">
    <h3 style="margin-bottom:10px;">🚨 অভিযোগ ও রিপোর্ট</h3>
    <div class="report-grid">
        <a href="complaint.php">অতিরিক্ত দামের অভিযোগ</a>
        <a href="govt_notice.php">সরকারি নোটিশ</a>
    </div>
</div>

</div>

<div class="footer">
© <?= date("Y"); ?> Government of Bangladesh | BSAMS  
<br>তথ্যসূত্র: কৃষি বিপণন অধিদপ্তর
</div>

</body>
</html>
