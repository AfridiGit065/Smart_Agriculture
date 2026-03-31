<?php
session_start();

/* ================= DB CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){
    die("Database connection failed");
}
mysqli_set_charset($conn,"utf8mb4");

/* ================= SESSION CHECK (TRADER ONLY) ================= */
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH TRADER INFO ================= */
$tq = mysqli_query($conn,"
    SELECT t.trader_id, t.market_id, m.market_name
    FROM traders t
    JOIN markets m ON t.market_id = m.market_id
    WHERE t.user_id = $user_id
");

$trader = mysqli_fetch_assoc($tq);
if(!$trader){
    die("Trader profile not found. Contact admin.");
}

$trader_id = $trader['trader_id'];
$market_id = $trader['market_id'];

/* ================= GOVT PRICE AUTO FETCH ================= */
$govt_price = null;
$selected_crop = null;

if(isset($_POST['crop_id'])){
    $selected_crop = $_POST['crop_id'];

    $gq = mysqli_query($conn,"
        SELECT price_per_unit
        FROM prices
        WHERE crop_id = $selected_crop
          AND price_type = 'OFFICIAL'
          AND status_id = 2
        ORDER BY price_date DESC
        LIMIT 1
    ");

    if($gq && mysqli_num_rows($gq) > 0){
        $govt_price = mysqli_fetch_assoc($gq)['price_per_unit'];
    } else {
        $govt_price = "Not announced yet";
    }
}

/* ================= SELL SUBMIT ================= */
if(isset($_POST['sell'])){

    $crop_id    = $_POST['sell_crop_id'];
    $qty        = $_POST['quantity'];
    $sell_price = $_POST['sell_price'];

    /* govt price validation */
    $gpq = mysqli_query($conn,"
        SELECT price_per_unit
        FROM prices
        WHERE crop_id = $crop_id
          AND price_type = 'OFFICIAL'
          AND status_id = 2
        ORDER BY price_date DESC
        LIMIT 1
    ");

    if(!$gpq || mysqli_num_rows($gpq)==0){
        die("Government price not set for this crop");
    }

    $gov_price = mysqli_fetch_assoc($gpq)['price_per_unit'];

    /* insert trader sell */
    mysqli_query($conn,"
        INSERT INTO prices (
            crop_id, market_id, trader_id,
            price_type, price_per_unit, quantity,
            price_date, status_id
        )
        VALUES (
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

    /* ---------- ANTI-CORRUPTION CHECK ---------- */
    if($sell_price > ($gov_price * 1.20)){
        $deviation = (($sell_price - $gov_price) / $gov_price) * 100;

        mysqli_query($conn,"
            INSERT INTO price_violation (
                trader_id, crop_id,
                govt_price, sold_price,
                deviation_percent, violation_date
            )
            VALUES (
                $trader_id,
                $crop_id,
                $gov_price,
                $sell_price,
                $deviation,
                CURDATE()
            )
        ");
    }

    $success_msg = "Sell record submitted successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Trader Sell Crop</title>
<link rel="stylesheet" href="trader.css">
</head>
<body>

<header class="header">
Bangladesh Smart Agriculture – Trader Sell Panel
</header>

<div class="dashboard">

<!-- ================= BACK BUTTON ================= -->
<div class="card">
<form action="trader.php">
<button type="submit">⬅ Back to Trader Dashboard</button>
</form>
</div>

<!-- ================= MARKET INFO ================= -->
<div class="card">
<h3>Market Information</h3>
<p><b>Market:</b> <?php echo $trader['market_name']; ?></p>
</div>

<!-- ================= AUTO GOVT PRICE ================= -->
<div class="card">
<h3>Government Price</h3>

<form method="POST">
<select name="crop_id" onchange="this.form.submit()" required>
<option value="">ফসল নির্বাচন করুন</option>
<?php
$crops = mysqli_query($conn,"SELECT crop_id, crop_name FROM crops");
while($c = mysqli_fetch_assoc($crops)){
    $sel = ($selected_crop == $c['crop_id']) ? "selected" : "";
    echo "<option value='{$c['crop_id']}' $sel>{$c['crop_name']}</option>";
}
?>
</select>
</form>

<?php if($govt_price !== null){ ?>
<p><b>Govt Price:</b> <?php echo $govt_price; ?> Tk/kg</p>
<?php } ?>
</div>

<!-- ================= SELL FORM ================= -->
<div class="card">
<h3>Sell Crop</h3>

<form method="POST">
<select name="sell_crop_id" required>
<option value="">ফসল নির্বাচন করুন</option>
<?php
$crops2 = mysqli_query($conn,"SELECT crop_id, crop_name FROM crops");
while($c2 = mysqli_fetch_assoc($crops2)){
    echo "<option value='{$c2['crop_id']}'>{$c2['crop_name']}</option>";
}
?>
</select>

<input type="number" name="quantity" placeholder="Quantity (kg)" required>
<input type="number" name="sell_price" placeholder="Sell Price (Tk/kg)" required>

<button type="submit" name="sell">Submit Sell Record</button>
</form>
</div>

</div>


<?php if(isset($success_msg)){ echo "<script>alert('$success_msg');</script>"; } ?>
</body>
</html>
