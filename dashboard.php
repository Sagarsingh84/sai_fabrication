<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin']))
{
header("Location: admin.html");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

/* Background */

body{
background:linear-gradient(135deg,#0f172a,#1e293b);
min-height:100vh;
padding:40px;
color:white;
}

/* Header */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h1{
font-size:32px;
letter-spacing:1px;
}

/* Logout Button */

.logout-btn{
background:#ef4444;
border:none;
padding:10px 18px;
border-radius:6px;
color:white;
cursor:pointer;
font-weight:bold;
}

.logout-btn:hover{
background:#dc2626;
}

/* Card */

.dashboard-card{
background:white;
color:black;
padding:25px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Table */

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#0f172a;
color:white;
}

tr:hover{
background:#f1f5f9;
}

/* Title */

.section-title{
font-size:22px;
margin-bottom:10px;
color:#111827;
}

</style>

</head>

<body>

<div class="header">
<h1>Sai Fabrication Admin Dashboard</h1>

<a href="logout.php">
<button class="logout-btn">Logout</button>
</a>

</div>

<div class="dashboard-card">

<h2 class="section-title">Customer Inquiries</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php

$sql = "SELECT * FROM inquiries";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
</tr>

<?php

}

?>

</table>

</div>

</body>
</html>