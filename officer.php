<?php
session_start();
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
    header("Location: index.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

/* APPROVE / REJECT */
if(isset($_POST['approve'])){
    $id = (int)$_POST['price_id'];
    mysqli_query($conn,"UPDATE prices SET status_id=2 WHERE price_id=$id");
    header("Location: officer.php?page=dashboard");
    exit;
}
if(isset($_POST['reject'])){
    $id = (int)$_POST['price_id'];
    mysqli_query($conn,"UPDATE prices SET status_id=3 WHERE price_id=$id");
    header("Location: officer.php?page=dashboard");
    exit;
}

/* COUNTS */
$farmers_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM farmers"))[0];
$traders_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM traders"))[0];
$complaints_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM complaints WHERE status='Pending'"))[0];

/* DATA */
$pending = mysqli_query($conn,"
SELECT p.price_id,u.name farmer_name,c.crop_name,p.price_per_unit,p.quantity
FROM prices p
JOIN farmers f ON p.farmer_id=f.farmer_id
JOIN users u ON f.user_id=u.user_id
JOIN crops c ON p.crop_id=c.crop_id
WHERE p.status_id=1
");

$hoarding = mysqli_query($conn,"
SELECT u.name trader_name,c.crop_name,
SUM(p.quantity) stock_qty,
DATEDIFF(CURDATE(),MAX(p.price_date)) inactive_days
FROM prices p
JOIN traders t ON p.trader_id=t.user_id
JOIN users u ON t.user_id=u.user_id
JOIN crops c ON p.crop_id=c.crop_id
WHERE p.status_id=2
GROUP BY t.user_id,c.crop_id
HAVING inactive_days>=7
");

$complaints = mysqli_query($conn,"
SELECT c.crop_name,cp.market_name,cp.reported_price,cp.description,cp.created_at
FROM complaints cp
JOIN crops c ON cp.crop_id=c.crop_id
WHERE cp.status='Pending'
");

$crops = mysqli_query($conn,"SELECT crop_id,crop_name FROM crops ORDER BY crop_name");

/* RISK MAP DATA */
$riskMarkets = mysqli_query($conn,"
SELECT m.market_id, m.market_name, m.latitude, m.longitude,
CASE
    WHEN (SELECT SUM(quantity) FROM prices p 
          WHERE p.market_id=m.market_id AND p.status_id=2) > 1000 
    THEN 'Hoarding'

    WHEN EXISTS (
        SELECT 1 FROM complaints cp 
        WHERE cp.market_name=m.market_name AND cp.status='Pending'
    )
    THEN 'Syndicate'

    ELSE 'Normal'
END AS risk_level
FROM markets m
WHERE m.latitude IS NOT NULL AND m.longitude IS NOT NULL
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Officer Panel</title>
<link rel="stylesheet" href="officer.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>

<div class="sidebar">
<h2><i class="fa-solid fa-shield-halved"></i> Officer Panel</h2>

<a href="?page=dashboard" class="<?=($page=='dashboard')?'active':''?>">Dashboard</a>
<a href="?page=hoarding" class="<?=($page=='hoarding')?'active':''?>">Hoarding Alerts</a>
<a href="?page=complaints" class="<?=($page=='complaints')?'active':''?>">Complaints</a>
<a href="?page=official" class="<?=($page=='official')?'active':''?>">Market Prices</a>
<a href="?page=riskmap" class="<?=($page=='riskmap')?'active':''?>">Market Risk Map</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<div class="header">
Bangladesh Smart Agriculture – Officer Control Center
</div>

<?php if($page=="dashboard"){ ?>

<div class="stats">
<div class="stat-card"><h3><?= $farmers_count ?></h3>Farmers</div>
<div class="stat-card"><h3><?= $traders_count ?></h3>Traders</div>
<div class="stat-card"><h3><?= $complaints_count ?></h3>Pending Complaints</div>
</div>

<div class="card">
<h3>Pending Farmer Proposals</h3>
<table>
<tr><th>Farmer</th><th>Crop</th><th>Price</th><th>Qty</th><th>Action</th></tr>
<?php while($p=mysqli_fetch_assoc($pending)){ ?>
<tr>
<td><?= $p['farmer_name'] ?></td>
<td><?= $p['crop_name'] ?></td>
<td><?= $p['price_per_unit'] ?></td>
<td><?= $p['quantity'] ?></td>
<td>
<form method="POST">
<input type="hidden" name="price_id" value="<?= $p['price_id'] ?>">
<button name="approve">Approve</button>
<button name="reject">Reject</button>
</form>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php } ?>

<?php if($page=="hoarding"){ ?>
<div class="card">
<h3>Hoarding Alerts</h3>
<table>
<tr><th>Trader</th><th>Crop</th><th>Stock</th><th>Inactive</th></tr>
<?php while($h=mysqli_fetch_assoc($hoarding)){ ?>
<tr>
<td><?= $h['trader_name'] ?></td>
<td><?= $h['crop_name'] ?></td>
<td><?= $h['stock_qty'] ?></td>
<td><?= $h['inactive_days'] ?> days</td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

<?php if($page=="complaints"){ ?>
<div class="card">
<h3>Public Complaints</h3>
<table>
<tr><th>Crop</th><th>Market</th><th>Price</th><th>Details</th><th>Date</th></tr>
<?php while($c=mysqli_fetch_assoc($complaints)){ ?>
<tr>
<td><?= $c['crop_name'] ?></td>
<td><?= $c['market_name'] ?></td>
<td><?= $c['reported_price'] ?></td>
<td><?= $c['description'] ?></td>
<td><?= $c['created_at'] ?></td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

<?php if($page=="official"){ ?>
<div class="card">
<h3>Official Market Price</h3>

<form method="GET">
<input type="hidden" name="page" value="official">
<select name="crop_id" required>
<option value="">Select Crop</option>
<?php while($c=mysqli_fetch_assoc($crops)){ ?>
<option value="<?= $c['crop_id'] ?>"
<?= (isset($_GET['crop_id']) && $_GET['crop_id']==$c['crop_id'])?'selected':'' ?>>
<?= $c['crop_name'] ?>
</option>
<?php } ?>
</select>
<button>View</button>
</form>

<?php
if(isset($_GET['crop_id'])){
$id=(int)$_GET['crop_id'];

$official=mysqli_query($conn,"
SELECT c.crop_name,p.price_per_unit,p.price_date
FROM prices p
JOIN crops c ON p.crop_id=c.crop_id
WHERE p.crop_id=$id
AND p.status_id=2
AND p.farmer_id IS NULL
AND p.trader_id IS NULL
ORDER BY p.price_date DESC LIMIT 1
");

if($official && mysqli_num_rows($official)>0){
$o=mysqli_fetch_assoc($official);
echo "<p style='margin-top:15px;font-size:18px;'>
<b>{$o['crop_name']}</b> - {$o['price_per_unit']} Tk/kg 
<br><small>Updated: {$o['price_date']}</small>
</p>";
}else{
echo "<p style='margin-top:15px;color:red;'>No official price found</p>";
}
}
?>

</div>
<?php } ?>

<?php if($page=="riskmap"){ ?>
<div class="card">
<h3>Market Risk Heatmap</h3>
<div id="riskMap" style="height:500px;"></div>
</div>

<script>
var map = L.map('riskMap').setView([23.6850,90.3563],7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

<?php while($m=mysqli_fetch_assoc($riskMarkets)){
$color="green";
if($m['risk_level']=="Hoarding") $color="red";
elseif($m['risk_level']=="Syndicate") $color="orange";
?>

L.circleMarker([<?= $m['latitude']?>,<?= $m['longitude']?>],
{radius:8,color:'<?= $color ?>',fillColor:'<?= $color ?>',fillOpacity:0.8})
.addTo(map)
.bindPopup("<b><?= $m['market_name']?></b><br><?= $m['risk_level']?>");

<?php } ?>
</script>
<?php } ?>

</div>
</body>
</html>
