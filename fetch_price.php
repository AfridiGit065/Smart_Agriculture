<?php
$conn = mysqli_connect("localhost","root","","smart_agriculture");
mysqli_set_charset($conn,"utf8mb4");

$selectedCrop = "";

if(isset($_GET['crop_id']) && $_GET['crop_id'] != ""){
    $selectedCrop = (int)$_GET['crop_id'];
    $condition = "AND c.crop_id = $selectedCrop";
}else{
    $condition = "";
}

$query = mysqli_query($conn,"
    SELECT c.crop_name, p.price_per_unit, p.price_date
    FROM prices p
    JOIN crops c ON p.crop_id = c.crop_id
    WHERE p.status_id = 2
      AND p.farmer_id IS NULL
      AND p.trader_id IS NULL
      $condition
      AND p.price_date = (
          SELECT MAX(p2.price_date)
          FROM prices p2
          WHERE p2.crop_id = p.crop_id
            AND p2.status_id = 2
            AND p2.farmer_id IS NULL
            AND p2.trader_id IS NULL
      )
    ORDER BY c.crop_name
");

if(mysqli_num_rows($query)>0){
    while($row=mysqli_fetch_assoc($query)){
        echo "<tr>
                <td>{$row['crop_name']}</td>
                <td class='price'>{$row['price_per_unit']} ৳</td>
                <td>".date("d M Y",strtotime($row['price_date']))."</td>
              </tr>";
    }
}else{
    echo "<tr><td colspan='3'>কোনো তথ্য পাওয়া যায়নি</td></tr>";
}
?>
