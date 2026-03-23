<?php

$token = $_GET["token"];

// Connect to MySQL database (Assuming you already have a database connection)
include("../FarmerPortal/database.php");

// Perform a query to check if the email exists in the farmerregistration table
$query = "SELECT * FROM farmerregistration WHERE reset_token_hash = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    $password_confirmation = $_POST['password_confirmation'];

    // Check if passwords match
    if ($password !== $password_confirmation) {
        die("Passwords do not match");
    }

    // Encrypt the password
    $encryption_iv = '2345678910111211';
    $encryption_key = "DE";
    $encryption = openssl_encrypt($password, 'AES-128-CTR', $encryption_key, 0, $encryption_iv);

    // Update password in the database
    $update_query = "UPDATE farmerregistration SET farmer_password = ? WHERE reset_token_hash = ?";
    $update_stmt = $mysqli->prepare($update_query);
    $update_stmt->bind_param("ss", $encryption, $token);
    $update_stmt->execute();

    // Close the prepared statement
    $update_stmt->close();

    // Close the database connection
    $mysqli->close();

    // Display an alert box upon successful password update
    echo "<script>alert('Password updated successfully'); window.location.href = 'FarmerLogin.php';</script>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>

<h1>Reset Password</h1>

<form method="post">

    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

    <label for="password">New password</label>
    <input type="password" id="password" name="password">

    <label for="password_confirmation">Repeat password</label>
    <input type="password" id="password_confirmation"
           name="password_confirmation">

    <button type="submit">Send</button>
</form>

</body>
</html>
