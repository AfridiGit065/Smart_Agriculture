<?php
session_start();

/* ================= DB ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$page = $_GET['page'] ?? "dashboard";

/* ================= PROFILE ================= */
$profileQ = mysqli_query($conn,"
SELECT u.name,t.trader_id,t.business_type,
m.market_name,m.market_id
FROM users u
JOIN traders t ON u.user_id=t.user_id
JOIN markets m ON t.market_id=m.market_id
WHERE u.user_id=$user_id
");

$profile = mysqli_fetch_assoc($profileQ);
$trader_id = $profile['trader_id'];
$market_id = $profile['market_id'];

/* ================= OFFICIAL BUY ================= */
if(isset($_POST['buy'])){
    $crop_id = (int)$_POST['crop_id'];
    $qty = (int)$_POST['quantity'];

    $priceQ = mysqli_query($conn,"
    SELECT price_per_unit FROM prices
    WHERE crop_id=$crop_id
    AND price_type='OFFICIAL'
    AND status_id=2
    ORDER BY price_date DESC LIMIT 1");

    if(mysqli_num_rows($priceQ)==0) die("Official price not set");

    $price = mysqli_fetch_assoc($priceQ)['price_per_unit'];
    $total = $price * $qty;

    mysqli_query($conn,"
    INSERT INTO prices(crop_id,market_id,trader_id,
    price_type,price_per_unit,quantity,price_date,status_id)
    VALUES($crop_id,$market_id,$trader_id,
    'OFFICIAL',$price,$qty,CURDATE(),2)");

    mysqli_query($conn,"
    INSERT INTO trader_stock(trader_id,crop_id,quantity)
    VALUES($trader_id,$crop_id,$qty)
    ON DUPLICATE KEY UPDATE quantity=quantity+$qty");

    mysqli_query($conn,"
    INSERT INTO bills(trader_id,crop_id,
    transaction_type,quantity,unit_price,
    total_amount,bill_date)
    VALUES($trader_id,$crop_id,
    'OFFICIAL_BUY',$qty,$price,$total,CURDATE())");

    header("Location: trader.php?page=history");
    exit;
}

/* ================= SELL ================= */
if(isset($_POST['sell'])){

    $crop_id = (int)$_POST['crop_id'];
    $qty = (int)$_POST['quantity'];
    $sell_price = (float)$_POST['sell_price'];

    $stockQ = mysqli_query($conn,"
        SELECT quantity FROM trader_stock
        WHERE trader_id=$trader_id AND crop_id=$crop_id
    ");

    if(mysqli_num_rows($stockQ) == 0){
        $error_msg = "No stock available for this crop";
    }
    else{

        $current = mysqli_fetch_assoc($stockQ)['quantity'];

        if($current < $qty){
            $error_msg = "Not enough stock available";
        }
        else{

            $total = $sell_price * $qty;

            mysqli_query($conn,"
                INSERT INTO prices(
                    crop_id, market_id, trader_id,
                    price_type, price_per_unit, quantity,
                    price_date, status_id
                )
                VALUES(
                    $crop_id,
                    $market_id,
                    $trader_id,
                    'TRADER',
                    $sell_price,
                    $qty,
                    CURDATE(),
                    2
                )
            ");

            mysqli_query($conn,"
                UPDATE trader_stock
                SET quantity = quantity - $qty
                WHERE trader_id=$trader_id AND crop_id=$crop_id
            ");

            mysqli_query($conn,"
                INSERT INTO bills(
                    trader_id, crop_id,
                    transaction_type, quantity,
                    unit_price, total_amount,
                    bill_date
                )
                VALUES(
                    $trader_id,
                    $crop_id,
                    'SELL',
                    $qty,
                    $sell_price,
                    $total,
                    CURDATE()
                )
            ");

            $success_msg = "Sell record submitted successfully";
        }
    }
}

/* ================= PROFIT SUMMARY ================= */
$buy_total=mysqli_fetch_row(mysqli_query($conn,"
SELECT IFNULL(SUM(total_amount),0) FROM bills
WHERE trader_id=$trader_id
AND transaction_type='OFFICIAL_BUY'
"))[0];

$sell_total=mysqli_fetch_row(mysqli_query($conn,"
SELECT IFNULL(SUM(total_amount),0) FROM bills
WHERE trader_id=$trader_id
AND transaction_type='SELL'
"))[0];

$profit=$sell_total-$buy_total;

/* ================= MONTHLY PROFIT ================= */
$monthlyQ=mysqli_query($conn,"
SELECT MONTHNAME(bill_date) month,
SUM(CASE WHEN transaction_type='SELL'
THEN total_amount ELSE 0 END) -
SUM(CASE WHEN transaction_type='OFFICIAL_BUY'
THEN total_amount ELSE 0 END) profit
FROM bills
WHERE trader_id=$trader_id
GROUP BY MONTH(bill_date)
");

$months=[];
$profits=[];
while($row=mysqli_fetch_assoc($monthlyQ)){
    $months[]=$row['month'];
    $profits[]=$row['profit'];
}

/* ================= STOCK LIST ================= */
$stockList=mysqli_query($conn,"
SELECT c.crop_name,s.quantity
FROM trader_stock s
JOIN crops c ON s.crop_id=c.crop_id
WHERE s.trader_id=$trader_id");

/* ================= HISTORY ================= */
$history=mysqli_query($conn,"
SELECT b.bill_id,c.crop_name,b.quantity,
b.unit_price,b.total_amount,
b.transaction_type,b.bill_date
FROM bills b
JOIN crops c ON b.crop_id=c.crop_id
WHERE b.trader_id=$trader_id
ORDER BY b.bill_date DESC");
?>


<!DOCTYPE html>
<html>
<head>
<title>Trader Panel</title>
<link rel="stylesheet" href="trader.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sidebar">
<h2>Trader Panel</h2>
<a href="trader.php?page=dashboard">Dashboard</a>
<a href="trader.php?page=official">Official Purchase</a>
<a href="trader.php?page=sell">Sell Crop</a>
<a href="trader.php?page=stock">Stock</a>
<a href="trader.php?page=history">History</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<span>Bangladesh Smart Agriculture – Trader Panel</span>
<a href="logout.php">Logout</a>
</div>

<?php if($page=="dashboard"){ ?>

<div class="stats">
<div class="stat-card"><h3><?= $profit ?></h3>Net Profit</div>
<div class="stat-card"><h3><?= $sell_total ?></h3>Total Revenue</div>
<div class="stat-card"><h3><?= $buy_total ?></h3>Total Purchase Cost</div>
</div>

<div class="card">
<h3>Trader Profile</h3>
<p><b>Name:</b> <?= $profile['name'] ?></p>
<p><b>Market:</b> <?= $profile['market_name'] ?></p>
<p><b>Business Type:</b> <?= $profile['business_type'] ?></p>
</div>

<div class="card">
<h3>Monthly Profit Chart</h3>
<canvas id="profitChart"></canvas>
</div>

<script>
const ctx=document.getElementById('profitChart');
new Chart(ctx,{
type:'bar',
data:{
labels:<?= json_encode($months) ?>,
datasets:[{
label:'Monthly Profit',
data:<?= json_encode($profits) ?>,
backgroundColor:'#004d99'
}]
}
});
</script>

<?php } ?>

<?php if($page=="official"){ ?>
<div class="card">
<h3>Official Purchase</h3>
<form method="POST">
<select name="crop_id" required>
<option value="">Select Crop</option>
<?php
$crops=mysqli_query($conn,"SELECT crop_id,crop_name FROM crops");
while($c=mysqli_fetch_assoc($crops)){
echo "<option value='{$c['crop_id']}'>{$c['crop_name']}</option>";
}
?>
</select>
<input type="number" name="quantity" placeholder="Quantity (kg)" required>
<button name="buy">Buy</button>
</form>
</div>
<?php } ?>

<?php if($page=="sell"){ ?>
<div class="card">
<h3>Sell Crop</h3>
<form method="POST">
<select name="crop_id" required>
<option value="">Select Crop</option>
<?php
$crops=mysqli_query($conn,"SELECT crop_id,crop_name FROM crops");
while($c=mysqli_fetch_assoc($crops)){
echo "<option value='{$c['crop_id']}'>{$c['crop_name']}</option>";
}
?>
</select>
<input type="number" name="quantity" required placeholder="Quantity">
<input type="number" name="sell_price" required placeholder="Sell Price">
<button name="sell">Sell</button>
</form>
</div>
<?php } ?>

<?php if($page=="stock"){ ?>
<div class="card">
<h3>Current Stock</h3>

<table class="stock-table">
<thead>
<tr>
<th>Crop</th>
<th>Available Quantity</th>
</tr>
</thead>

<tbody>
<?php while($s=mysqli_fetch_assoc($stockList)){ ?>
<tr>
<td><?= $s['crop_name'] ?></td>
<td><?= $s['quantity'] ?> kg</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
<?php } ?>


<?php if($page=="history"){ ?>
<div class="card">
<h3>Transaction History</h3>

<table class="history-table">
<thead>
<tr>
<th>Crop</th>
<th>Qty</th>
<th>Unit Price</th>
<th>Total</th>
<th>Type</th>
<th>Date</th>
<th>Bill</th>
</tr>
</thead>

<tbody>
<?php while($h=mysqli_fetch_assoc($history)){ ?>
<tr>
<td><?= $h['crop_name'] ?></td>
<td><?= $h['quantity'] ?> kg</td>
<td><?= number_format($h['unit_price'],2) ?> Tk</td>
<td><?= number_format($h['total_amount'],2) ?> Tk</td>
<td><?= $h['transaction_type'] ?></td>
<td><?= $h['bill_date'] ?></td>
<td>
<a class="download-btn"
href="print_bill.php?bill_id=<?= $h['bill_id'] ?>">
Download
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
<?php } ?>



</div>
<?php if(isset($error_msg)){ ?>
<script>
alert("<?= $error_msg ?>");
</script>
<?php } ?>

<?php if(isset($success_msg)){ ?>
<script>
alert("<?= $success_msg ?>");
window.location.href="trader.php?page=history";
</script>
<?php } ?>

</body>
</html>
