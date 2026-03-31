<?php
session_start();
$conn = mysqli_connect("localhost","root","","smart_agriculture");
mysqli_set_charset($conn,"utf8mb4");

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
    header("Location: index.php");
    exit;
}

/* ================= FREEZE / UNFREEZE ================= */
if(isset($_POST['action']) && isset($_POST['market_id'])){
    $market_id = (int)$_POST['market_id'];
    $action = $_POST['action'];

    if($action == "freeze"){
        mysqli_query($conn,"
        UPDATE markets SET is_frozen = 1
        WHERE market_id = $market_id
        ");
        $msg = "Market Frozen Successfully";
    }

    if($action == "unfreeze"){
        mysqli_query($conn,"
        UPDATE markets SET is_frozen = 0
        WHERE market_id = $market_id
        ");
        $msg = "Market Unfrozen Successfully";
    }
}

$markets = mysqli_query($conn,"
SELECT market_id,market_name,is_frozen
FROM markets
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Freeze Market Control</title>

<!-- Font Awesome for Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
  min-height:100vh;
  background:
    linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
    url("admin_bg.jpg") center/cover no-repeat fixed;
  font-family:Segoe UI;
  color:#fff;
  display:flex;
  justify-content:center;
  align-items:center;
  position:relative;
}

/* ===== BACK ICON ===== */
.back-btn{
  position:absolute;
  top:25px;
  left:25px;
  background:rgba(255,255,255,0.15);
  backdrop-filter:blur(10px);
  padding:10px 14px;
  border-radius:12px;
  color:#fff;
  text-decoration:none;
  font-size:18px;
  transition:.3s;
}

.back-btn:hover{
  background:rgba(255,255,255,0.3);
  transform:translateX(-4px);
}

/* ===== CARD ===== */
.card{
  width:550px;
  padding:35px;
  border-radius:22px;
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(18px);
  box-shadow:0 25px 50px rgba(0,0,0,.6);
}

h2{
  text-align:center;
  margin-bottom:20px;
}

/* ===== TABLE ===== */
table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}

th,td{
  padding:10px;
  text-align:center;
}

th{
  background:rgba(255,255,255,0.15);
}

tr{
  border-bottom:1px solid rgba(255,255,255,0.1);
}

/* ===== BUTTONS ===== */
button{
  padding:8px 14px;
  border:none;
  border-radius:8px;
  font-weight:bold;
  cursor:pointer;
  transition:.3s;
}

.freeze{
  background:#ff4d4d;
  color:#fff;
}

.unfreeze{
  background:#4cff88;
  color:#000;
}

.freeze:hover{ background:#cc0000; }
.unfreeze:hover{ background:#2ecc71; }

/* ===== STATUS ===== */
.status{
  font-weight:bold;
}

.frozen{ color:#ff4d4d; }
.active{ color:#4cff88; }

.success{
  margin-bottom:15px;
  text-align:center;
  color:#4cff88;
  font-weight:bold;
}
</style>
</head>
<body>

<!-- 🔙 BACK TO ADMIN -->
<a href="admin.php" class="back-btn">
<i class="fa-solid fa-arrow-left"></i>
</a>

<div class="card">
<h2>🚨 Market Freeze Control Panel</h2>

<?php if(isset($msg)){ ?>
<div class="success"><?= $msg ?></div>
<?php } ?>

<table>
<tr>
<th>Market</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($m=mysqli_fetch_assoc($markets)){ ?>
<tr>
<td><?= $m['market_name'] ?></td>

<td class="status <?= $m['is_frozen'] ? 'frozen' : 'active' ?>">
<?= $m['is_frozen'] ? "Frozen" : "Active" ?>
</td>

<td>
<form method="POST" style="display:inline;">
<input type="hidden" name="market_id" value="<?= $m['market_id'] ?>">

<?php if(!$m['is_frozen']){ ?>
<input type="hidden" name="action" value="freeze">
<button class="freeze">Freeze</button>
<?php } else { ?>
<input type="hidden" name="action" value="unfreeze">
<button class="unfreeze">Unfreeze</button>
<?php } ?>

</form>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
