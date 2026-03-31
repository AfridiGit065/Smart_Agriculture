<?php
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Connection failed: " . mysqli_connect_error()); }

echo "Database Connected.\n";

$location = 'Manikganj'; // Hardcoded for testing, matches Abdul Karim
echo "Checking data for location: $location\n";

// Check Seasonal Advisory
$sql = "SELECT * FROM seasonal_advisory WHERE district='$location'";
$res = mysqli_query($conn, $sql);
if($res){
    echo "Seasonal Advisory Rows: " . mysqli_num_rows($res) . "\n";
    while($row = mysqli_fetch_assoc($res)){
        echo " - Found: " . $row['season'] . " / " . substr($row['advisory_text'], 0, 20) . "...\n";
    }
} else {
    echo "Seasonal Advisory Query Failed: " . mysqli_error($conn) . "\n";
}

// Check District Recommendation
$sql = "SELECT * FROM district_recommendation WHERE district='$location'";
$res = mysqli_query($conn, $sql);
if($res){
    echo "District Rec Rows: " . mysqli_num_rows($res) . "\n";
    while($row = mysqli_fetch_assoc($res)){
        echo " - Found: " . substr($row['recommendation_text'], 0, 20) . "...\n";
    }
} else {
    echo "District Rec Query Failed: " . mysqli_error($conn) . "\n";
}

// Check Executives
$sql = "SELECT * FROM executives WHERE district='$location'";
$res = mysqli_query($conn, $sql);
if($res){
    echo "Executives Rows: " . mysqli_num_rows($res) . "\n";
    while($row = mysqli_fetch_assoc($res)){
        echo " - Found: " . $row['name'] . "\n";
    }
} else {
    echo "Executives Query Failed: " . mysqli_error($conn) . "\n";
}

?>
