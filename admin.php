<?php
session_start();

/* ================= DB CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

/* ================= SESSION CHECK ================= */
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
    header("Location: index.php");
    exit;
}

/* ================= SAFE VALUE FUNCTION ================= */
function val($conn,$q){
    $r=mysqli_query($conn,$q);
    if($r && mysqli_num_rows($r)>0){
        return mysqli_fetch_row($r)[0];
    }
    return 0;
}

/* ================= BASIC COUNTS ================= */
$totalFarmers  = val($conn,"SELECT COUNT(*) FROM farmers");
$totalTraders  = val($conn,"SELECT COUNT(*) FROM traders");
$totalOfficers = val($conn,"SELECT COUNT(*) FROM users WHERE role_id=3");
$totalMarkets  = val($conn,"SELECT COUNT(*) FROM markets");

/* ================= HOARDING ================= */
$hoarding = val($conn,"
SELECT COUNT(*) FROM (
  SELECT trader_id
  FROM prices
  WHERE status_id=2
  GROUP BY trader_id
  HAVING DATEDIFF(CURDATE(),MAX(price_date))>=7
)x");

/* ================= PRICE VIOLATION (>20%) ================= */
$syndicate = val($conn,"
SELECT COUNT(*) FROM price_violation
WHERE deviation_percent > 20");

/* ================= TOTAL VIOLATION ================= */
$violation = val($conn,"SELECT COUNT(*) FROM price_violation");

/* ================= COMPLAINT ANALYTICS ================= */
$today = val($conn,"SELECT COUNT(*) FROM complaints WHERE DATE(created_at)=CURDATE()");
$weekly = val($conn,"SELECT COUNT(*) FROM complaints WHERE created_at>=DATE_SUB(CURDATE(),INTERVAL 7 DAY)");
$totalC = val($conn,"SELECT COUNT(*) FROM complaints");
$resolved = val($conn,"SELECT COUNT(*) FROM complaints WHERE status='Resolved'");

$resolvedP = $totalC>0 ? round(($resolved/$totalC)*100,1) : 0;
$pendingP = 100 - $resolvedP;

/* ================= RISK LEVEL ================= */
$highRisk = $hoarding + $syndicate;
$safe = $totalMarkets - $highRisk;

/* ================= FARMER AVAILABILITY ================= */
$farmer = mysqli_query($conn,"
SELECT c.crop_name,
       SUM(p.quantity) qty,
       u.location,
       MAX(p.price_date) last_update
FROM prices p
JOIN farmers f ON p.farmer_id=f.farmer_id
JOIN users u ON f.user_id=u.user_id
JOIN crops c ON p.crop_id=c.crop_id
WHERE p.status_id=2
GROUP BY c.crop_name,u.location
");

/* ================= TRADER STOCK ================= */
$trader = mysqli_query($conn,"
SELECT c.crop_name,
       SUM(p.quantity) qty,
       m.market_name,
       MAX(p.price_date) last_update,
       DATEDIFF(CURDATE(),MAX(p.price_date)) inactive
FROM prices p
JOIN traders t ON p.trader_id=t.user_id
JOIN markets m ON p.market_id=m.market_id
JOIN crops c ON p.crop_id=c.crop_id
WHERE p.status_id=2
GROUP BY c.crop_name,m.market_name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<header class="header">
<span>Bangladesh Smart Agriculture – Full Control Center</span>
<a href="logout.php">Logout</a>
</header>

<div class="dashboard">

<div class="card"><h3>Total Farmers</h3><div class="kpi"><?= $totalFarmers ?></div></div>
<div class="card"><h3>Total Traders</h3><div class="kpi"><?= $totalTraders ?></div></div>
<div class="card"><h3>Market Officers</h3><div class="kpi"><?= $totalOfficers ?></div></div>
<div class="card"><h3>Active Markets</h3><div class="kpi"><?= $totalMarkets ?></div></div>

<div class="card">
<h3>Live Risk Counter</h3>
<p class="red">🔴 High Risk: <?= $highRisk ?></p>
<p class="orange">🟠 Medium Risk: <?= $violation ?></p>
<p class="green">🟢 Safe Markets: <?= $safe ?></p>
</div>

<div class="card">
<h3>Complaint Analytics</h3>
<p>Today: <?= $today ?></p>
<p>Weekly: <?= $weekly ?></p>
<p>Resolved: <?= $resolvedP ?>%</p>
<p>Pending: <?= $pendingP ?>%</p>
</div>

<div class="card">
<h3>Price Violations (>20%)</h3>
<div class="kpi red"><?= $syndicate ?></div>
</div>

<div class="card">
<h3>Admin Power Tools</h3>

<form action="national_status.php" method="GET">
<button type="submit">🌾 National Crop Status</button>
</form>

<form action="freeze_market.php" method="POST">
<button type="submit">🚨 Emergency Freeze Market</button>
</form>

<form action="flag_trader.php" method="POST">
<button type="submit">🏷 Flag Trader</button>
</form>

<form action="export_report.php" method="GET">
<button type="submit">📤 Export Report</button>
</form>

</div>
</div>

<div class="availability-section">
<h3>Farmer Crop Availability</h3>
<table>
<tr><th>Crop</th><th>Quantity</th><th>District</th><th>Last Update</th></tr>
<?php while($f=mysqli_fetch_assoc($farmer)){ ?>
<tr>
<td><?= $f['crop_name'] ?></td>
<td><?= $f['qty'] ?></td>
<td><?= $f['location'] ?></td>
<td><?= $f['last_update'] ?></td>
</tr>
<?php } ?>
</table>
</div>

<div class="availability-section">
<h3>Trader Stock Availability</h3>
<table>
<tr><th>Crop</th><th>Quantity</th><th>Market</th><th>Status</th></tr>
<?php while($t=mysqli_fetch_assoc($trader)){ ?>
<tr>
<td><?= $t['crop_name'] ?></td>
<td><?= $t['qty'] ?></td>
<td><?= $t['market_name'] ?></td>
<td>
<?php if($t['inactive']>=7){ ?>
<span class="badge red">🚨 Hoarding (<?= $t['inactive'] ?> days)</span>
<?php } else { ?>
<span class="badge green">Normal</span>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
