<?php
include("../Includes/db.php");
session_start();

// Fetch all farmers from the database
$get_farmers = "SELECT * FROM farmerregistration";
$result = mysqli_query($con, $get_farmers);

// Check if any farmers exist
if (mysqli_num_rows($result) > 0) {
    echo "<nav class='navbar navbar-expand-lg navbar-dark bg-dark'>";
    echo "<a class='navbar-brand' href='#'><img src='agro.png' alt='Logo' style='height:50px;'></a>";
    echo "<button class='navbar-toggler' type='button' data-toggle='collapse' data-target='#navbarSupportedContent' aria-controls='navbarSupportedContent' aria-expanded='false' aria-label='Toggle navigation'>";
    echo "<span class='navbar-toggler-icon'></span>";
    echo "</button>";
    echo "<div class='collapse navbar-collapse' id='navbarSupportedContent'>";
    echo "<ul class='navbar-nav ml-auto'>";
    echo "<li class='nav-item'>";
    echo "<a class='nav-link' href='CartPage.php'><i class='fa fa-shopping-cart'></i> Cart <span id='icon' class='badge badge-success'>0</span></a>";
    echo "</li>";
    echo "<li class='nav-item'>";
    echo "<a class='nav-link' href='#'><i class='far fa-user-circle'></i> Profile</a>";
    echo "</li>";
    echo "<li class='nav-item'>";
    echo "<a class='nav-link' href='../Includes/logout.php'><i class='fas fa-sign-out-alt'></i> Logout</a>";
    echo "</li>";
    echo "</ul>";
    echo "</div>";
    echo "</nav>";

    echo "<div class='container'>";
    echo "<div class='row justify-content-center'>";
    while ($row = mysqli_fetch_assoc($result)) {
        // Assign farmer details to variables
        $farmer_id = $row['farmer_id'];
        $farmer_name = $row['farmer_name'];
        $farmer_phone = $row['farmer_phone'];
        $farmer_address = $row['farmer_address'];
        $farmer_state = $row['farmer_state'];
        $farmer_district = $row['farmer_district'];

        // Display farmer details
        echo "<div class='col-12 col-sm-6 col-md-4 col-lg-3'>";
        echo "<div class='card mt-3'>";
        echo "<div class='card-body'>";
        echo "<img src='farmer_image.jpg' class='card-img-top' alt='Farmer Image'>";
        echo "<h5 class='card-title'>$farmer_name</h5>";
        echo "<p class='card-text'>$farmer_address, $farmer_district, $farmer_state</p>";
        echo "<a href='#' class='btn btn-primary'>View Profile</a>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
    echo "</div>"; // row
    echo "</div>"; // container
} else {
    echo "No farmers found.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://kit.fontawesome.com/c587fc1763.js" crossorigin="anonymous"></script>
</head>

<body>
    <section id="footer" class="myfooter">
        <div class="container">
            <div class="row text-center text-xs-center text-sm-left text-md-left">
                <div class="col aligncenter">
                    <p>Payment Option</p>
                    <img src="../Images/Website/paytm1.jpg" alt="paytm">
                    <img src="../Images/Website/cod.jpg" alt="paytm" style="height:37px">
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 mt-2 mt-sm-5">
                    <ul class="list-unstyled list-inline social text-center">
                        <li class="list-inline-item"><a href="javascript:void();"><i class="fa fa-facebook"></i></a></li>
                        <li class="list-inline-item"><a href="javascript:void();"><i class="fa fa-twitter"></i></a></li>
                        <li class="list-inline-item"><a href="javascript:void();"><i class="fa fa-instagram"></i></a></li>
                        <li class="list-inline-item"><a href="javascript:void();"><i class="fa fa-google-plus"></i></a></li>
                        <li class="list-inline-item"><a href="javascript:void();" target="_blank"><i class="fa fa-envelope"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 mt-2 mt-sm-2 text-center">
                    <p><u><a href="https://www.agrocraft.com/">AgroCraft Corporation</a></u> is a Multitrading Company for farmers ang traders</p>
                    <p class="h6">Copy All right Reversed.<a class="text-green ml-2" href="https://www.google.com" target="_blank">Agrotech</a></p>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
