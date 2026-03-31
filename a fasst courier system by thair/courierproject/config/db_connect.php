<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "courier_db";

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    $conn->select_db($dbname);
} else {
    die("Error creating database: " . $conn->error);
}

// Include the schema creation if necessary (simplified for this task)
// For a production app, we would run the .sql file separately.
?>
