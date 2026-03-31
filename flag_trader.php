<?php
session_start();
$conn = mysqli_connect("localhost","root","","smart_agriculture");
mysqli_set_charset($conn,"utf8mb4");

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
    header("Location: index.php");
    exit;
}

if(isset($_POST['trader_id'])){
    $id = (int)$_POST['trader_id'];

    mysqli_query($conn,"
    UPDATE traders 
    SET investigation_status='Under Investigation'
    WHERE trader_id=$id
    ");

    $msg = "Trader Flagged for Investigation";
}

$traders = mysqli_query($conn,"
SELECT t.trader_id,u.name,t.investigation_status
FROM traders t
JOIN users u ON t.user_id=u.user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Flag Trader</title>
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
}

.card{
  width:450px;
  padding:35px;
  border-radius:22px;
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(18px);
  box-shadow:0 25px 50px rgba(0,0,0,.6);
  text-align:center;
  position:relative;
}

h2{
  margin-bottom:20px;
}

select{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:none;
  margin-bottom:15px;
  font-size:14px;
}

button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:12px;
  font-weight:bold;
  cursor:pointer;
  transition:.3s;
}

.flag-btn{
  background:#ffb347;
  color:#000;
}

.flag-btn:hover{
  background:#ff9900;
}

.back-btn{
  margin-top:12px;
  background:#4da6ff;
  color:#fff;
}

.back-btn:hover{
  background:#1a8cff;
}

.success{
  margin-bottom:15px;
  color:#4cff88;
  font-weight:bold;
}
</style>
</head>
<body>

<div class="card">

<h2>🏷 Flag Trader</h2>

<?php if(isset($msg)){ ?>
<div class="success"><?= $msg ?></div>
<?php } ?>

<form method="POST">
<select name="trader_id" required>
<option value="">Select Trader</option>
<?php while($t=mysqli_fetch_assoc($traders)){ ?>
<option value="<?= $t['trader_id'] ?>">
<?= $t['name'] ?> 
(<?= $t['investigation_status'] ?>)
</option>
<?php } ?>
</select>

<button type="submit" class="flag-btn">Flag Trader</button>
</form>

<!-- BACK BUTTON -->
<form action="admin.php" method="get">
<button type="submit" class="back-btn">⬅ Back to Admin Dashboard</button>
</form>

</div>

</body>
</html>
