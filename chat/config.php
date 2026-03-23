<?php
  $hostname = "localhost";
  $username = "root";
  $password = "";
  $dbname = "impulse101";

  $conn = mysqli_connect($hostname, $username, $password, $dbname);
  if(!$conn){
    echo "Database connection error".mysqli_connect_error();
  }

  $con = mysqli_connect("localhost","root","","impulse101");
      
  if (mysqli_connect_errno()) {
          echo "Failed to connect to MySql " . mysqli_connect_error();
  }
 
