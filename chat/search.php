<?php
session_start();
include_once "config.php";

$outgoing_id = $_SESSION['unique_id'];
$searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);

// Modify the query to search for farmers in the farmerregistration table
$sql = "SELECT * FROM farmerregistration WHERE NOT unique_id = {$outgoing_id} AND (farmer_name LIKE '%{$searchTerm}%')";
$output = "";
$query = mysqli_query($conn, $sql);
if(mysqli_num_rows($query) > 0){
    include_once "data.php"; // Assuming this file handles displaying the search results
}else{
    $output .= 'No farmer found related to your search term';
}
echo $output;
?>
