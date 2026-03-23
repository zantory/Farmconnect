<?php 
session_start();
if(isset($_SESSION['unique_id'])){
    include_once "config.php";
    $outgoing_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $output = "";

    // Modify the query to include both buyerregistration and farmerregistration tables
    $buyer_query = mysqli_query($conn, "SELECT is_farmer FROM buyerregistration WHERE unique_id = {$outgoing_id}");
    $buyer_row = mysqli_fetch_assoc($buyer_query);
    $buyer_is_farmer = 0;

    if ($buyer_is_farmer == 1) {
        // If the logged-in user is a farmer, fetch messages with both buyers and farmers
        $sql = "SELECT * FROM messages 
                LEFT JOIN farmerregistration ON farmerregistration.unique_id = messages.outgoing_msg_id
                LEFT JOIN buyerregistration ON buyerregistration.unique_id = messages.outgoing_msg_id
                WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
                OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
    } else {
        // If the logged-in user is a buyer, only fetch messages with farmers
        $sql = "SELECT * FROM messages 
                LEFT JOIN farmerregistration ON farmerregistration.unique_id = messages.outgoing_msg_id
                WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
                OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
    }

    $query = mysqli_query($conn, $sql);
    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_assoc($query)){
            if($row['outgoing_msg_id'] === $outgoing_id){
                $output .= '<div class="chat outgoing">
                            <div class="details">
                                <p>'. $row['msg'] .'</p>
                            </div>
                            </div>';
            }else{
                $output .= '<div class="chat incoming">
                           
                            <div class="details">
                                <p>'. $row['msg'] .'</p>
                            </div>
                            </div>';
            }
        }
    }else{
        $output .= '<div class="text">No messages are available. Once you send a message, they will appear here.</div>';
    }
    echo $output;
} else {
    header("location: BuyerLogin.php");
}
?>
