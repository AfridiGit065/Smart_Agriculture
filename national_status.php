<?php
session_start();

$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){ die("Database connection failed"); }
mysqli_set_charset($conn,"utf8mb4");

$sql = "
SELECT 
    c.crop_name,
    IFNULL(SUM(fp.quantity),0) AS farmer_qty,
    IFNULL(SUM(tp.quantity),0) AS market_qty,
    d.demand_quantity
FROM crops c
LEFT JOIN crop_demand d ON c.crop_id = d.crop_id
LEFT JOIN prices fp 
    ON c.crop_id = fp.crop_id
    AND fp.farmer_id IS NOT NULL
    AND fp.status_id = 2
LEFT JOIN prices tp 
    ON c.crop_id = tp.crop_id
    AND tp.trader_id IS NOT NULL
    AND tp.status_id = 2
GROUP BY c.crop_id, c.crop_name, d.demand_quantity
ORDER BY c.crop_name
";

$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>National Crop Status</title>
<link rel="stylesheet" href="national_status.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<a href="admin.php" class="back-btn">
<i class="fa-solid fa-arrow-left"></i>
</a>

<div class="header">
📊 Bangladesh National Crop Supply & Demand Status
</div>

<div class="table-box">
<table>
<tr>
<th>Crop</th>
<th>Farmer Production</th>
<th>Market Supply</th>
<th>Govt Demand</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ 

if($row['farmer_qty'] >= $row['demand_quantity'] 
   && $row['market_qty'] >= $row['demand_quantity']){
    $badge = "<span class='status-ok'>OK</span>";
}else{
    $badge = "<span class='status-short'>SHORTAGE</span>";
}
?>

<tr>
<td><?= $row['crop_name'] ?></td>
<td><?= $row['farmer_qty'] ?></td>
<td><?= $row['market_qty'] ?></td>
<td><?= $row['demand_quantity'] ?></td>
<td><?= $badge ?></td>
</tr>

<?php } ?>
</table>
</div>

</body>
</html>
