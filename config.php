<?php
// Include required files
include "./env.php"; // Holds important variables
include "./includes/fetch-location.php"; // Fetches the visitor's location data

// Set the timezone to Asia/Kolkata
date_default_timezone_set('asia/kolkata');

// Determine the database connection details based on the client's IP address
if ($_SERVER['SERVER_ADDR'] == $_SERVER['REMOTE_ADDR']) {
    $username = "root";
    $password = "";
} else {
    $username = "extensio_root";
    $password = "6ehRO}6hKc5c";
}

// Define the remaining database connection details
$dbname = "extensio_website";
$servername = "localhost";

// Create a new mysqli connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection for errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start a new PHP session
session_start();

// Get the current timestamp
$createdAt = date("Y-m-d H:i:s");

// Check if the visitor's IP address is already in the database
$isAny = $conn->query("SELECT * FROM visiter WHERE visiterIp = '$visiterIp'");

// If the visitor's IP is not in the database, add a new row
if ($isAny->num_rows < 1) {
    $conn->query("INSERT INTO visiter(visiterIp,visiterCity,visiterRegion,visiterCountry,visiterPostal,visiterLatitude,visiterLongitude,createdAt)VALUES('$visiterIp','$visiterCity','$visiterRegion','$visiterCountry',$visiterPostal,$visiterLatitude,$visiterLongitude,'$createdAt')");
} 
// If the visitor's IP is already in the database, update the existing row
else {
    $conn->query("UPDATE visiter SET visiterCity = '$visiterCity', visiterRegion = '$visiterRegion', visiterCountry = '$visiterCountry', visiterPostal = $visiterPostal, visiterLatitude = $visiterLatitude, visiterLongitude = $visiterLongitude ,createdAt = '$createdAt' WHERE visiterIp = '$visiterIp'");
}