<?php

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$amount = $_POST['amount'];
$method = $_POST['method'];

$sql = "INSERT INTO payments(name,email,amount,payment_method)
VALUES('$name','$email','$amount','$method')";

if(mysqli_query($conn,$sql))
{
    // get last inserted id
    $payment_id = mysqli_insert_id($conn);

    header("Location: invoice.php?id=$payment_id");
}
else
{
    echo "Payment Failed";
}

?>