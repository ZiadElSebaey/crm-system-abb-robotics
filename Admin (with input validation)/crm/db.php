<?php
$servername = "localhost";
$username = "root"; // Default in MAMP
$password = "root"; // Default in MAMP
$database = "crm_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
