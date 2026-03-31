<?php
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Connection failed: " . mysqli_connect_error()); }

echo "Database Connected.\n";

// Check if tables exist
$tables = ['seasonal_advisory', 'district_recommendation', 'executives'];
foreach($tables as $t){
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$t'");
    if(mysqli_num_rows($check) > 0){
        echo "Table '$t' EXISTS.\n";
        
        // Check data count
        $count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $t"));
        echo " - Rows: " . $count[0] . "\n";
        
        // Check specific data for Manikganj
        if($t != 'executives'){ // executives has different structure
             $manik = mysqli_query($conn, "SELECT * FROM $t WHERE district='Manikganj'");
             echo " - Manikganj Data: " . mysqli_num_rows($manik) . "\n";
        }
    } else {
        echo "Table '$t' DOES NOT EXIST.\n";
    }
}

// Check sample farmer
$farmer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='karim@gmail.com'"));
if($farmer){
    echo "Farmer 'Abdul Karim' Location: " . $farmer['location'] . "\n";
} else {
    echo "Farmer 'Abdul Karim' NOT FOUND.\n";
}

?>
