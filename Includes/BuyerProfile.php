<?php
if (isset($_SESSION['email'])) {
echo "../BuyerPortal/BuyerProfile.php";
}
else {
echo "../auth/BuyerLogin.php";
}
?>