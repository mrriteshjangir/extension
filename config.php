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

// Refuse implicit connection defaults when deployment configuration is missing.
if ($servername === false || trim($servername) === '' || $username === false || trim($username) === '' || $dbname === false || trim($dbname) === '' || $password === false) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    if (!$conn || $conn->connect_error) {
        http_response_code(500);
        exit('Database connection failed.');
    }
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit('Database connection failed.');
}

// Start a new PHP session
session_start();

// Get the current timestamp
$createdAt = date("Y-m-d H:i:s");

// Store visitor metadata using prepared statements, not interpolated SQL.
$lookup = $conn->prepare("SELECT 1 FROM visiter WHERE visiterIp = ? LIMIT 1");
$lookup->bind_param("s", $visiterIp);
$lookup->execute();
$lookup->store_result();
$exists = $lookup->num_rows > 0;
$lookup->close();

if (!$exists) {
    $stmt = $conn->prepare("INSERT INTO visiter(visiterIp,visiterCity,visiterRegion,visiterCountry,visiterPostal,visiterLatitude,visiterLongitude,createdAt) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssdds", $visiterIp, $visiterCity, $visiterRegion, $visiterCountry, $visiterPostal, $visiterLatitude, $visiterLongitude, $createdAt);
} else {
    $stmt = $conn->prepare("UPDATE visiter SET visiterCity = ?, visiterRegion = ?, visiterCountry = ?, visiterPostal = ?, visiterLatitude = ?, visiterLongitude = ?, createdAt = ? WHERE visiterIp = ?");
    $stmt->bind_param("ssssddss", $visiterCity, $visiterRegion, $visiterCountry, $visiterPostal, $visiterLatitude, $visiterLongitude, $createdAt, $visiterIp);
}
$stmt->execute();
$stmt->close();
