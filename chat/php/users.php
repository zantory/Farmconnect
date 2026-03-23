<?php
session_start();
include_once "../config.php";

$outgoing_id = $_SESSION['unique_id'];
$sql = mysqli_query($conn, "SELECT * FROM buyerregistration WHERE unique_id = {$_SESSION['unique_id']}");
if (mysqli_num_rows($sql) > 0) {
    $row = mysqli_fetch_assoc($sql);
    $is_farmer = $row['is_farmer'];
} else {
    // Check if user is a farmer
    $sql = mysqli_query($conn, "SELECT * FROM farmerregistration WHERE unique_id = {$_SESSION['unique_id']}");
    if (mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        $is_farmer = $row['is_farmer'];
    } 
}

if ($is_farmer) {

  

    // Assuming $outgoing_id is already defined
    
    $sql = "SELECT * FROM buyerregistration WHERE NOT unique_id = {$outgoing_id} ORDER BY buyer_id DESC";
    
    $query = mysqli_query($conn, $sql);
    
    $output = "";
    
    if (mysqli_num_rows($query) == 0) {
      $output .= "No  available to chat";  // Change message for clarity
    } else {
      include_once "../data.php"; // Assuming this file handles displaying buyer users
    }
    
    $query = "SELECT * FROM farmerregistration WHERE NOT unique_id = {$outgoing_id} ORDER BY farmer_id DESC";
    
    $query12 = mysqli_query($conn, $sql2);
    
    if (mysqli_num_rows($query12) == 0) {
      // Existing logic for no farmers available remains the same (can be combined if desired)
    } else {
      include_once "../data.php"; // Assuming this file handles displaying farmer users (can be modified)
    }
    
    echo $output;
    
  
    


 
} else {
$sql = "SELECT * FROM farmerregistration WHERE NOT unique_id = {$outgoing_id} ORDER BY farmer_id DESC";
$query = mysqli_query($conn, $sql);
$output = "";
  if(mysqli_num_rows($query) == 0){
    $output .= "No farmers are available to chat";
   }elseif(mysqli_num_rows($query) > 0){
    include_once "../data.php"; // Assuming this file handles displaying the list of farmers
  }
 echo $output;
 
}
?>
