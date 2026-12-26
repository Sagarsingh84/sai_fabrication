<?php

include "db.php";

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries(name,mobile,email,message)
VALUES('$name','$mobile','$email','$message')";

?>

<!DOCTYPE html>
<html>
<head>
<title>Inquiry Status</title>

<style>

body{
margin:0;
padding:0;
font-family:Arial;
background:linear-gradient(135deg,#0f172a,#1e293b);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Card */
.card{
background:white;
padding:40px;
border-radius:12px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
width:350px;
}

/* Icon */
.icon{
font-size:50px;
margin-bottom:15px;
}

/* Success */
.success{
color:#22c55e;
}

/* Error */
.error{
color:#ef4444;
}

/* Button */
button{
margin-top:20px;
padding:10px 20px;
border:none;
background:#f97316;
color:white;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#ea580c;
}

</style>

</head>

<body>

<div class="card">

<?php

if(mysqli_query($conn,$sql))
{
?>

<div class="icon success">✔</div>
<h2 class="success">Inquiry Submitted!</h2>
<p>Your request has been sent successfully.<br>We will contact you soon.</p>

<a href="index.html">
<button>Back to Home</button>
</a>

<?php
}
else
{
?>

<div class="icon error">✖</div>
<h2 class="error">Submission Failed</h2>
<p>Something went wrong. Please try again.</p>

<a href="contact.html">
<button>Try Again</button>
</a>

<?php
}
?>

</div>

</body>
</html>
