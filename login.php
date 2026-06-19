<?php

session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0)
{
$_SESSION['admin'] = $username;

header("Location: dashboard.php");
}
else
{
echo "<h2 style='color:red'>Invalid Username or Password</h2>";
}

?>