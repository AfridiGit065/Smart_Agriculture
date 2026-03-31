<?php
session_start();

/* ================= DB CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

/* ================= SESSION CHECK ================= */
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$section = $_GET['section'] ?? 'dashboard';

/* ================= FETCH FARMER ================= */
$fq = mysqli_query($conn,"
SELECT u.name,u.phone,u.location,f.farmer_id
FROM users u
JOIN farmers f ON u.user_id=f.user_id
WHERE u.user_id=$user_id
");

if(!$fq || mysqli_num_rows($fq)==0){
    die("Farmer profile not found.");
}
$farmer = mysqli_fetch_assoc($fq);


/* ================= WEATHER ================= */
$temperature = null;
$condition   = null;
$advice      = null;

$districtEncoded = urlencode($farmer['location']);
$apiKey = "e482e809590dcd6a7417253e430d8c7d"; // নিজের API বসাও

$weatherRaw = @file_get_contents("https://api.openweathermap.org/data/2.5/weather?q=$districtEncoded,BD&appid=$apiKey&units=metric");

if($weatherRaw){
    $weather = json_decode($weatherRaw,true);
    if(isset($weather['main']['temp'])){
        $temperature = $weather['main']['temp'];
        $condition   = $weather['weather'][0]['description'];

        if($temperature > 35){
            $advice = "High temperature detected. Increase irrigation.";
        } elseif(strpos($condition,'rain') !== false){
            $advice = "Rain expected. Avoid fertilizer application.";
        } else {
            $advice = "Weather stable for cultivation.";
        }
    }
}


/* ================= LOCAL OFFICER ================= */
$localOfficer = null;
$officerQ = mysqli_query($conn,"
SELECT name,phone,email
FROM executives
WHERE district='{$farmer['location']}'
LIMIT 1
");
if($officerQ && mysqli_num_rows($officerQ)>0){
    $localOfficer = mysqli_fetch_assoc($officerQ);
}


/* ================= SEASONAL ADVISORY ================= */
$seasonalData = null;

$seasonQuery = mysqli_query($conn,"
SELECT season, advisory_text
FROM seasonal_advisory
WHERE district='{$farmer['location']}'
ORDER BY id DESC
LIMIT 1
");

if($seasonQuery && mysqli_num_rows($seasonQuery)>0){
    $seasonalData = mysqli_fetch_assoc($seasonQuery);
}



/* ================= DISTRICT RECOMMENDATION ================= */
$districtData = null;

$districtQuery = mysqli_query($conn,"
SELECT recommendation_text
FROM district_recommendation
WHERE district='{$farmer['location']}'
ORDER BY id DESC
LIMIT 1
");

if($districtQuery && mysqli_num_rows($districtQuery)>0){
    $districtData = mysqli_fetch_assoc($districtQuery);
}



/* ================= DISTRICT COORDINATES ================= */
$districtCoord = null;
$coordQ = mysqli_query($conn,"
SELECT latitude,longitude
FROM district_coordinates
WHERE district='{$farmer['location']}'
LIMIT 1
");
if($coordQ && mysqli_num_rows($coordQ)>0){
    $districtCoord = mysqli_fetch_assoc($coordQ);
}


/* ================= MARKET MAP ================= */
$marketMap = null;

if($districtCoord && !empty($districtCoord['latitude']) && !empty($districtCoord['longitude'])){

    $lat = $districtCoord['latitude'];
    $lon = $districtCoord['longitude'];

   $marketMap = mysqli_query($conn,"
SELECT market_name, latitude, longitude,
( 6371 * acos(
    cos( radians($lat) ) *
    cos( radians( latitude ) ) *
    cos( radians( longitude ) - radians($lon) ) +
    sin( radians($lat) ) *
    sin( radians( latitude ) )
) ) AS distance
FROM markets
WHERE latitude IS NOT NULL AND longitude IS NOT NULL
HAVING distance < 50
ORDER BY distance
");

}
else{
    $marketMap = mysqli_query($conn,"
        SELECT market_name, latitude, longitude
        FROM markets
        LIMIT 10
    ");
}


/* ================= SELL ================= */
if(isset($_POST['sell'])){

    $crop_id  = (int)$_POST['sell_crop_id'];
    $qty      = (int)$_POST['quantity'];
    $price    = (float)$_POST['price'];
    $marketId = (int)$_POST['market_id'];

    $statusRow = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT status_id FROM price_status WHERE status_name='Pending'
    "));
    $status_id = $statusRow['status_id'];

    mysqli_query($conn,"
        INSERT INTO prices
        (crop_id,market_id,farmer_id,price_per_unit,quantity,price_date,status_id)
        VALUES
        ($crop_id,$marketId,{$farmer['farmer_id']},$price,$qty,CURDATE(),$status_id)
    ");

    echo "<script>alert('Proposal submitted successfully');</script>";
}


/* ================= MY PROPOSALS ================= */
$myProposals = mysqli_query($conn,"
SELECT c.crop_name,p.quantity,p.price_per_unit,
       s.status_name,p.price_date
FROM prices p
JOIN crops c ON p.crop_id=c.crop_id
JOIN price_status s ON p.status_id=s.status_id
WHERE p.farmer_id={$farmer['farmer_id']}
ORDER BY p.price_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Farmer Dashboard</title>
<link rel="stylesheet" href="farmer.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>

<body>
<div class="dashboard-wrapper">

<aside class="sidebar">
    <div class="sidebar-top">
        <img src="1.jpg" class="logo">
        <h3>বাংলাদেশ স্মার্ট এগ্রিকালচার</h3>
        <small>কৃষক ড্যাশবোর্ড</small>
    </div>
    <nav>
        <a href="?section=dashboard"> ড্যাশবোর্ড</a>
        <a href="?section=sell"> বিক্রি</a>
        <a href="?section=proposals"> আমার প্রস্তাব</a>
        <a href="logout.php">🚪 লগআউট</a>
    </nav>
</aside>

<main class="main-content">

<h2>স্বাগতম, <?= htmlspecialchars($farmer['name']); ?></h2>

<?php if($section=='dashboard'): ?>

<div class="dashboard-grid">

<!-- Profile -->
<div class="glass-card">
<h3>👨‍🌾 Profile</h3>
<p><strong>Name:</strong> <?= htmlspecialchars($farmer['name']); ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($farmer['phone']); ?></p>
<p><strong>District:</strong> <?= htmlspecialchars($farmer['location']); ?></p>
<p><strong>ID:</strong> <?= $farmer['farmer_id']; ?></p>
</div>

<!-- Weather -->
<div class="glass-card">
<h3>🌦 Weather</h3>
<?php if($temperature): ?>
<p><?= $temperature ?>°C</p>
<p><?= ucfirst($condition) ?></p>
<p><?= $advice ?></p>
<?php else: ?>
<p>Weather unavailable.</p>
<?php endif; ?>
</div>

<!-- Seasonal -->
<div class="glass-card">
<h3>🌱 Seasonal Advisory</h3>
<?php if($seasonalData): ?>
<p><strong><?= $seasonalData['season'] ?></strong></p>
<p><?= $seasonalData['advisory_text'] ?></p>
<?php else: ?>
<p>No advisory available.</p>
<?php endif; ?>
</div>

<!-- District Recommendation -->
<div class="glass-card">
<h3> District Recommendation</h3>
<?php if($districtData): ?>
<p><?= $districtData['recommendation_text'] ?></p>
<?php else: ?>
<p>No recommendation available.</p>
<?php endif; ?>
</div>

<!-- Officer -->
<div class="glass-card">
<h3>👨‍💼 Local Officer</h3>
<?php if($localOfficer): ?>
<p><?= $localOfficer['name']; ?></p>
<p><?= $localOfficer['phone']; ?></p>
<?php else: ?>
<p>No officer assigned.</p>
<?php endif; ?>
</div>

</div>

<!-- ================= FULL WIDTH MAP ================= -->
<div class="glass-card full-map">
<h3>🗺Nearby Markets</h3>
<div id="map"></div>
</div>

<?php endif; ?>

<?php if($section=='sell'): ?>
<div class="glass-card">
<form method="POST">
<select name="sell_crop_id" required>
<option value="">Select Crop</option>
<?php
$crops=mysqli_query($conn,"SELECT crop_id,crop_name FROM crops");
while($c=mysqli_fetch_assoc($crops)){
echo "<option value='{$c['crop_id']}'>{$c['crop_name']}</option>";
}
?>
</select>

<input type="number" name="quantity" placeholder="Quantity" required>
<input type="number" name="price" placeholder="Price" required>

<select name="market_id" required>
<option value="">Select Market</option>
<?php
$markets=mysqli_query($conn,"SELECT market_id,market_name FROM markets");
while($m=mysqli_fetch_assoc($markets)){
echo "<option value='{$m['market_id']}'>{$m['market_name']}</option>";
}
?>
</select>

<button type="submit" name="sell">Submit</button>
</form>
</div>
<?php endif; ?>

<?php if($section=='proposals'): ?>
<div class="glass-card">
<table>
<tr><th>Crop</th><th>Qty</th><th>Price</th><th>Status</th></tr>
<?php
if($myProposals && mysqli_num_rows($myProposals)>0){
while($p=mysqli_fetch_assoc($myProposals)){
echo "<tr>
<td>{$p['crop_name']}</td>
<td>{$p['quantity']}</td>
<td>{$p['price_per_unit']}</td>
<td>{$p['status_name']}</td>
</tr>";
}}
?>
</table>
</div>
<?php endif; ?>

</main>
</div>

<script>
var map;

<?php if($districtCoord): ?>
map = L.map('map').setView([<?= $districtCoord['latitude']?>,<?= $districtCoord['longitude']?>],10);
<?php else: ?>
map = L.map('map').setView([23.6850,90.3563],7);
<?php endif; ?>

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
attribution:'© OpenStreetMap'
}).addTo(map);

<?php
if($marketMap && mysqli_num_rows($marketMap)>0){
while($m=mysqli_fetch_assoc($marketMap)){
if(!empty($m['latitude']) && !empty($m['longitude'])){
?>
L.marker([<?= $m['latitude']?>,<?= $m['longitude']?>])
.addTo(map)
.bindPopup("<b><?= htmlspecialchars($m['market_name'])?></b>");
<?php }}} ?>
</script>

</body>
</html>
