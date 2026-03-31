<?php
/* ================= DATABASE CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){
    die("Database connection failed");
}
mysqli_set_charset($conn,"utf8mb4");

/* ================= FORM SUBMIT ================= */
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $crop_id        = (int)$_POST['crop_id'];
    $market_name    = mysqli_real_escape_string($conn, trim($_POST['market_name']));
    $reported_price = (float)$_POST['reported_price'];
    $description    = mysqli_real_escape_string($conn, trim($_POST['description']));

    if($crop_id && $market_name && $reported_price){

        /* ===== GET OFFICIAL PRICE ===== */
        $official_price = null;
        $price_difference = null;

        $officialQ = mysqli_query($conn,"
            SELECT price_per_unit 
            FROM prices 
            WHERE crop_id=$crop_id
            AND status_id=2
            AND farmer_id IS NULL
            AND trader_id IS NULL
            ORDER BY price_date DESC
            LIMIT 1
        ");

        if($officialQ && mysqli_num_rows($officialQ)>0){
            $officialRow = mysqli_fetch_assoc($officialQ);
            $official_price = (float)$officialRow['price_per_unit'];
            $price_difference = $reported_price - $official_price;
        }

        /* ===== INSERT COMPLAINT ===== */
        $insert = mysqli_query($conn,"
            INSERT INTO complaints (
                crop_id,
                market_name,
                reported_price,
                description,
                status,
                official_price,
                price_difference
            ) VALUES (
                $crop_id,
                '$market_name',
                $reported_price,
                '$description',
                'Pending',
                ".($official_price ?? "NULL").",
                ".($price_difference ?? "NULL")."
            )
        ");

        if($insert){
            $success = true;
        } else {
            $error = "অভিযোগ জমা দেওয়া সম্ভব হয়নি: " . mysqli_error($conn);
        }
    } else {
        $error = "সব ঘর সঠিকভাবে পূরণ করুন";
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>বাজারদর অভিযোগ | BSAMS</title>
<link rel="stylesheet" href="complaint.css">
</head>
<body>

<div class="header">
    <h1>বাজারে অতিরিক্ত দামের অভিযোগ</h1>
    <p>Government Market Monitoring Portal</p>
</div>

<div class="container">

<div class="notice">
    ❗ সরকারি দামের চেয়ে বেশি দামে পণ্য বিক্রি হলে অভিযোগ করুন।  
    আপনার পরিচয় সম্পূর্ণ গোপন রাখা হবে।
</div>

<?php if(isset($success)){ ?>
<div class="success">
    ✅ অভিযোগ সফলভাবে জমা হয়েছে।  
    <?php if(isset($price_difference)){ ?>
        <br>সরকারি দাম থেকে পার্থক্য: <strong><?= $price_difference ?> টাকা</strong>
    <?php } ?>
</div>
<?php } ?>

<?php if(isset($error)){ ?>
<div class="error">
    ❌ <?= $error; ?>
</div>
<?php } ?>

<form method="POST">

<label>ফসল নির্বাচন করুন</label>
<select name="crop_id" required>
<option value="">ফসল নির্বাচন করুন</option>
<?php
$crops = mysqli_query($conn,"SELECT crop_id, crop_name FROM crops ORDER BY crop_name");
while($c = mysqli_fetch_assoc($crops)){
    echo "<option value='{$c['crop_id']}'>{$c['crop_name']}</option>";
}
?>
</select>

<label>বাজার নির্বাচন করুন</label>
<select name="market_name" id="marketSelect" required>
<option value="">বাজার নির্বাচন করুন</option>
<?php
$markets = mysqli_query($conn,"SELECT market_name FROM markets ORDER BY market_name");
while($m = mysqli_fetch_assoc($markets)){
    echo "<option value='{$m['market_name']}'>{$m['market_name']}</option>";
}
?>
</select>

<label>দেখা দাম (টাকা/কেজি)</label>
<input type="number" name="reported_price" step="0.01" required>

<label>বিস্তারিত (ঐচ্ছিক)</label>
<textarea name="description" rows="4"></textarea>

<button type="submit">অভিযোগ জমা দিন</button>

</form>

<div class="actions">
    <a href="fairprice.php" class="secondary">← ন্যায্য বাজারদরে ফিরে যান</a>
</div>

</div>

<div class="footer">
    © <?= date("Y"); ?> Government of Bangladesh | BSAMS  
    <br>
    এই অভিযোগ সরাসরি কৃষি বিপণন অধিদপ্তরে পাঠানো হয়
</div>

<script>
/* ===== Auto Select Active Market (Browser Location ভিত্তিক) ===== */
if(navigator.geolocation){
    navigator.geolocation.getCurrentPosition(function(position){

        // এখানে চাইলে future এ nearest market detect করতে পারবে
        // আপাতত শুধু first market auto select

        const marketDropdown = document.getElementById("marketSelect");
        if(marketDropdown.options.length > 1){
            marketDropdown.selectedIndex = 1;
        }

    });
}
</script>

</body>
</html>
