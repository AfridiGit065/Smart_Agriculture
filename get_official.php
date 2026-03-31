<?php
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){
    echo "—";
    exit;
}
mysqli_set_charset($conn,"utf8mb4");

if(!isset($_GET['crop_id'])){
    echo "—";
    exit;
}

$crop_id = intval($_GET['crop_id']);

$q = mysqli_query($conn,"
    SELECT p.price_per_unit
    FROM prices p
    JOIN price_status s ON p.status_id = s.status_id
    WHERE p.crop_id = $crop_id
      AND p.farmer_id IS NULL
      AND s.status_name = 'Approved'
    ORDER BY p.price_date DESC
    LIMIT 1
");

if($q && mysqli_num_rows($q) > 0){
    echo mysqli_fetch_assoc($q)['price_per_unit'];
} else {
    echo "Not set";
}
