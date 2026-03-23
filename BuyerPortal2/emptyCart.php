<?php
include("../Functions/functions.php");

global $con;
$sess_phone_number = $_SESSION['email'];

$get_items = "Delete from cart where email = '$sess_email'";
$run_items =  mysqli_query($con, $get_items);

echo "<script>window.open('CartPage.php','_self')</script>"
?>