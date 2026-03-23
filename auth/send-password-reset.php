<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
$host = "localhost";
$dbname = "impulse101";
$username = "root";
$password = "";

$connection = new mysqli($host, $username, $password, $dbname);
// Retrieve email from form submission
$email = $_POST['email'];

// Connect to MySQL database (Assuming you already have a database connection)
 include("../Includes/db.php");

// Perform a query to check if the email exists in the farmerregistration table
$query = "SELECT * FROM farmerregistration WHERE farmer_email = '$email'";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) == 1) {
    // Email exists, proceed with sending reset email
    $row = mysqli_fetch_assoc($result);

    // Generate a unique token for password reset
    $token = bin2hex(random_bytes(16));

    // Calculate expiry time (e.g., 1 hour from now)
    $expiryTime = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Store token and expiry time in the database
    $updateQuery = "UPDATE farmerregistration SET reset_token_hash = '$token', reset_token_expires_at = '$expiryTime' WHERE farmer_email = '$email'";
    mysqli_query($connection, $updateQuery);

    // Configure PHPMailer
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'starkjha@gmail.com';
    $mail->Password = 'gpzp cebc zbfj optz';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Email content
    $mail->setFrom('starkjha@gmail.com', 'FarmConnect');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset';
    $mail->Body = "Click the following link to reset your password: <a href='http://localhost/Agrocraft-An-E-Commerce-Website-For-Fresh-Farm-Produce-Vegetables-And-Fruits-master/auth/reset-password.php?token=$token'>Reset Password</a>";

    // Send email
    if ($mail->send()) {
        echo 'Password reset email sent. Please check your inbox.';
    } else {
        echo 'Error sending email: ' . $mail->ErrorInfo;
    }
} else {
    // Email doesn't exist
    echo 'Email not found in our records.';
}

// Close database connection
mysqli_close($connection);
?>
