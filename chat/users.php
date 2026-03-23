



<?php
session_start();
include_once "config.php";

// Check if user is logged in
if (!isset($_SESSION['unique_id'])) {

    exit(); // Stop further execution
}

// Fetch user details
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
    } else {
        // Redirect if user details not found in either table
        header("location: BuyerLogin.php");
        exit(); // Stop further execution
    }
}

// Render UI based on user type
if ($is_farmer) {
    renderUI($row, true);
} else {
    renderUI($row, false);
}

function renderUI($row, $is_farmer) {
    ?>
    <?php include_once "header.php"; ?>
    <body>
        <div class="wrapper">
            <section class="users">
                <header>
                    <div class="content">
                        <div class="details">
                            <span><?php echo $is_farmer ? $row['farmer_name'] : $row['buyer_name']; ?></span>
                             
                        </div>
                    </div>
                </header>
                <div class="search">
                    <span class="text">Select a <?php echo $is_farmer ? 'user' : 'farmer'; ?> to start chat</span>
                    <input type="text" placeholder="Enter <?php echo $is_farmer ? 'user' : 'farmer'; ?> name to search...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                <div class="users-list">
                    <!-- Render list of all users -->
                </div>
            </section>
        </div>
        <script src="users.js"></script>
    </body>
    </html>
    <?php
}
?>
