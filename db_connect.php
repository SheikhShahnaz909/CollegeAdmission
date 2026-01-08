<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "yenepoya_college"; // make sure this DB exists

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Remove the 'echo' statement below!
// echo "Connected successfully!"; 
?>