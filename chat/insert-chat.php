<?php
include_once "header.php";
session_start();

if (isset($_SESSION['unique_id'])) {
    include_once "config.php";
    
    $outgoing_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Check if the logged-in user is a Buyer or Farmer
    $buyer_query = mysqli_query($conn, "SELECT is_farmer FROM buyerregistration WHERE unique_id = {$outgoing_id}");
    $buyer_row = mysqli_fetch_assoc($buyer_query);
    $buyer_is_farmer = $buyer_row['is_farmer'];

    // If the logged-in user is a Buyer, they can only message Farmers
    if ($buyer_is_farmer == 0 && !empty($message)) {
        $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg)
                                    VALUES ({$incoming_id}, {$outgoing_id}, '{$message}')") or die(mysqli_error($conn)); // Check for errors
    } else if ($buyer_is_farmer == 1 && !empty($message)) {
        // If the logged-in user is a Farmer, they can message both Buyers and other Farmers
        $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg)
                                    VALUES ({$incoming_id}, {$outgoing_id}, '{$message}')") or die(mysqli_error($conn)); // Check for errors
    }
    
} else {
    header("location: BuyerLogin.php");
}
?>
