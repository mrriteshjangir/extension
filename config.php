<?php
// Include required files
include "./env.php"; // Holds important variables
include "./includes/fetch-location.php"; // Fetches the visitor's location data

// Set the timezone to Asia/Kolkata
date_default_timezone_set('asia/kolkata');

// Database configuration is supplied by the hosting environment.
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$servername = getenv('DB_HOST');

// Create a new mysqli connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection for errors
if ($conn->connect_error) {
    http_response_code(500);
    exit('Database connection failed.');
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