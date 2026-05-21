<?php
$servername = "localhost";
$username = "root";
$password = "";  // Replace with your actual password
$dbname = "flight_mgt"; // Database name
$port = 1111; // Port number (since you're using 1221 for MySQL)

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
