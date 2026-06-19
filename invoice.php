<?php
include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM payments WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

$amount = $row['amount'];
$gst = $amount * 0.12;
$total = $amount + $gst;
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice - Sai Fabrication</title>

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#0f172a,#1e293b);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Invoice */
.invoice{
background:white;
padding:30px;
width:420px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Header */
.header{
text-align:center;
}

.header h2{
color:#22c55e;
}

/* Table */
table{
width:100%;
margin-top:20px;
border-collapse:collapse;
}

td{
padding:8px;
}

/* Total */
.total{
font-weight:bold;
font-size:18px;
color:#16a34a;
}

/* Button */
button{
margin-top:15px;
width:100%;
padding:10px;
border:none;
background:#f97316;
color:white;
border-radius:6px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="invoice">

<div class="header">
<h2>✔ Payment Successful (Demo)</h2>
<h3>Sai Fabrication</h3>
<p>Invoice ID: INV<?php echo $row['id']; ?></p>
</div>

<hr>

<p><b>Name:</b> <?php echo $row['name']; ?></p>
<p><b>Email:</b> <?php echo $row['email']; ?></p>
<p><b>Date:</b> <?php echo $row['date']; ?></p>

<hr>

<table>
<tr>
<td>Service Amount</td>
<td align="right">₹<?php echo $amount; ?></td>
</tr>

<tr>
<td>GST (0.12%)</td>
<td align="right">₹<?php echo $gst; ?></td>
</tr>

<tr>
<td class="total">Total Amount</td>
<td align="right" class="total">₹<?php echo $total; ?></td>
</tr>
</table>

<hr>

<p><b>Payment Method:</b> <?php echo $row['payment_method']; ?></p>

<h3 style="text-align:center;">Thank You!</h3>

<a href="index.html">
<button>Back to Home</button>
</a>

</div>

</body>
</html>