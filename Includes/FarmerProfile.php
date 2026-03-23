<?php
if (isset($_SESSION['email'])) {
echo "../FarmerPortal/FarmerProfile.php";
}
else {
echo "../auth/FarmerLogin.php";
}
?>