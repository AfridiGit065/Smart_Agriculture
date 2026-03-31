<?php

require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$conn = mysqli_connect("localhost","root","","smart_agriculture");
mysqli_set_charset($conn,"utf8mb4");

$bill_id = (int)$_GET['bill_id'];

$q = mysqli_query($conn,"
SELECT b.*, c.crop_name, u.name trader_name, m.market_name
FROM bills b
JOIN crops c ON b.crop_id=c.crop_id
JOIN traders t ON b.trader_id=t.trader_id
JOIN users u ON t.user_id=u.user_id
JOIN markets m ON t.market_id=m.market_id
WHERE b.bill_id=$bill_id
");

$data = mysqli_fetch_assoc($q);
if(!$data){ die("Bill not found"); }

$html = "
<h2 style='text-align:center;'>Bangladesh Smart Agriculture</h2>
<hr>
<p><b>Bill ID:</b> {$data['bill_id']}</p>
<p><b>Date:</b> {$data['bill_date']}</p>
<p><b>Trader:</b> {$data['trader_name']}</p>
<p><b>Market:</b> {$data['market_name']}</p>
<hr>
<table width='100%' border='1' cellpadding='8'>
<tr>
<th>Crop</th>
<th>Type</th>
<th>Qty</th>
<th>Unit Price</th>
<th>Total</th>
</tr>
<tr>
<td>{$data['crop_name']}</td>
<td>{$data['transaction_type']}</td>
<td>{$data['quantity']} kg</td>
<td>{$data['unit_price']} Tk</td>
<td>{$data['total_amount']} Tk</td>
</tr>
</table>
<h3 style='text-align:right;'>Total: {$data['total_amount']} Tk</h3>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/* FORCE DOWNLOAD */
$dompdf->stream("bill_{$bill_id}.pdf", ["Attachment"=>1]);
