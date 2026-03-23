<?php
include("../Includes/db.php");
session_start();
$sessemail = $_SESSION['email'];

// Fetch user data from the database
$sql = "SELECT * FROM farmerregistration WHERE farmer_email = '$sessemail'";
$run_query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($run_query);

// Populate form fields with existing details
$name = $row['farmer_name'];
//$email = $row['farmer_email'];
$phone = $row['farmer_phone'];
$address = $row['farmer_address'];
$pan = $row['farmer_pan'];
$bank = $row['farmer_bank'];
$city = $row['farmer_city'];

// On clicking save details button
if (isset($_POST['savedetails'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    //$email = mysqli_real_escape_string($con, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['phonenumber']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $city = mysqli_real_escape_string($con, $_POST['cityvalue']);
    $account = mysqli_real_escape_string($con, $_POST['account']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);

    // Update user data in the database
    $query = "UPDATE farmerregistration SET 
              farmer_name = '$name', 
              farmer_phone = '$phonenumber', 
              farmer_address = '$address', 
              farmer_city = '$city', 
              farmer_pan = '$pan', 
              farmer_bank = '$account' 
              WHERE farmer_email = '$sessemail'";

    $run_register_query = mysqli_query($con, $query);
    if ($run_register_query) {
        echo "<script>alert('Details updated successfully')</script>";
        echo "<script>window.open('farmerHomepage.php','_self')</script>";
    } else {
        echo "<script>alert('Error updating details')</script>";
    }
}
?>

<!DOCTYPE html>
<html>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://kit.fontawesome.com/c587fc1763.js" crossorigin="anonymous"></script>
    <title>Edit Farmer Profile </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../portal_files/bootstrap.min.css">

    <style>
    @import url(https://fonts.googleapis.com/css?family=Raleway:300,400,600);
    .myfooter {
        background-color: #292b2c;

        color: goldenrod;
        margin-top: 15px;
    }

    .aligncenter {
        text-align: center;
    }

    a {
        color: goldenrod;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    nav {
        background-color: #292b2c;
    }

    .navbar-custom {
        background-color: #292b2c;
    }

    /* change the brand and text color */
    .navbar-custom .navbar-brand,
    .navbar-custom .navbar-text {
        background-color: #292b2c;
    }

    .navbar-custom .navbar-nav .nav-link {
        background-color: #292b2c;
    }

    .navbar-custom .nav-item.active .nav-link,
    .navbar-custom .nav-item:hover .nav-link {
        background-color: #292b2c;
    }


    .mybtn {
        border-color: green;
        border-style: solid;
    }


    .right {
        display: flex;
    }

    .left {
        display: none;
    }

    .cart {
        /* margin-left:10px; */
        margin-right: -9px;
    }

    .profile {
        margin-right: 2px;

    }

    .login {
        margin-right: -2px;
        margin-top: 12px;
        display: none;
    }

    .searchbox {
        width: 60%;
    }

    .lists {
        display: inline-block;
    }

    .moblists {
        display: none;
    }

    .logins {
        text-align: center;
        margin-right: -30%;
        margin-left: 35%;
    }
  body{
        margin: 0;
        font-size: .9rem;
        font-weight: 400;
        line-height: 1.6;
        color: #212529;
        text-align: left;
        background-color: #f5f8fa;
    }

    .my-form, .login-form
    {
        font-family: Raleway, sans-serif;
    }

    .my-form
    {
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
    }

    .my-form .row
    {
        margin-left: 0;
        margin-right: 0;
    }

    .login-form
    {
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
    }

    .login-form .row
    {
        margin-left: 0;
        margin-right: 0;
    }
    @media only screen and (min-device-width:320px) and (max-device-width:480px) {
        /* .mycarousel {
            display: none;
        }

        .firstimage {
            height: auto;
            width: 90%;
        }

        .card {
            width: 80%;
            margin-left: 10%;
            margin-right: 10%;

        }

        .col {
            margin-top: 20px;
        } */

        .right {
            display: none;
            background-color: #ff5500;
        }

        /* 
            .settings{
            margin-left:79%;
        } */
        .left {
            display: flex;
        }

        .moblogo {
            display: none;
        }

        .logins {
            text-align: center;
            margin-right: 35%;
            padding: 15px;
        }

        .searchbox {
            width: 95%;
            margin-right: 5%;
            margin-left: 0%;
        }

        .moblists {
            display: inline-block;
            text-align: center;
            width: 100%;
        }
        /* .pic{
        height:auto;
    } */
    
    /* .mobtext{
        display:none;
    }
    .destext{
        display:inline-block;
        width:90%;
        margin-left: 5%;
        margin-right: 5%;
    } */
    }
    </style>
</head>


<body>
 
<main class="my-form">
		<div class="cotainer">
			<div class="row justify-content-center">
				<div class="col-md-8">
					<div class="card">
						<div class="card-header" style="background-color:#292b2c"><h4 style="font-style:bold;color:goldenrod">Edit Farmer Profile<h4></div>
						<div class="card-body border border-dark">
							<form name="my-form"  method="post">

								<div class="form-group row">
									<label for="full_name" class="col-md-4 col-form-label text-md-right"><i class="fas fa-user mr-2"></i><b>Full Name</b></label>
									<div class="col-md-6">
										<input type="text" id="full_name" class="form-control border border-dark" name="name" value="<?php echo $name ?>" required>
									</div>
								</div>



								<div class="form-group row">
									<label for="phone_number" class="col-md-4 col-form-label text-md-right"><i class="fas fa-phone-alt mr-2"></i><b>Phone Number</b></label>
									<div class="col-md-6">
										<input type="text" id="phone_number" class="form-control border border-dark" name="phonenumber" value="<?php echo $phone ?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="address" class="col-md-4 col-form-label text-md-right"><i class="fas fa-home mr-2"></i><b>Present Address</b></label>
									<div class="col-md-6">
										<textarea type="text" id="address" class="form-control border border-dark" rows="4" name="address" value="<?php echo $address ?>" required></textarea>
									</div>
								</div>	
							
                                <div class="form-group row">

    <label for="cities" class="col-md-4 col-form-label text-md-right"><b><i class="fas fa-globe-americas mr-2"></i>City</b></label>
    <div class="col-md-6">
        <select name="cityvalue" id="cities" class="form-control border border-dark">
            <option value="0">--Select City--</option>
            <script>
                var cities = ['Vilnius', 'Kaunas', 'Klaipėda', 'Šiauliai', 'Panevėžys', 'Alytus', 'Marijampolė', 'Mažeikiai', 'Jonava', 'Utena', 'Telšiai', 'Ukmergė', 'Tauragė', 'Visaginas', 'Telsiai', 'Šilutė', 'Palanga', 'Kretinga', 'Radviliškis', 'Šakiai'];
                cities.forEach(function(city) {
                    document.write('<option value="' + city + '">' + city + '</option>');
                });
            
            </script>
        </select>
    </div>
</div>

                                

                                <div class="form-group row">
									<label for="account2" class="col-md-4 col-form-label text-md-right"><i class="fas fa-pencil-alt mr-2"></i><b>Personal Identification No.</b></label>
									<div class="col-md-6">
										<input type="text" id="account2" class="form-control border border-dark" name="pan" value="<?php echo $pan ?>" required>
									</div>
								</div>

                                <div class="form-group row">
									<label for="account1" class="col-md-4 col-form-label text-md-right"><i class="fas fa-university mr-2"></i><b>Rev Account Tag</b></label>
									<div class="col-md-6">
										<input type="text" id="account1" class="form-control border border-dark" name="account" value="<?php echo $bank ?>" required>
									</div>
								</div>



								<div class="col-md-6 offset-md-4">
									<button type="submit" class="btn btn-primary " style="background-color:#292b2c;color:goldenrod"   name="savedetails" value="savedetails">
										Save Details
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
   
</body>

</html>
