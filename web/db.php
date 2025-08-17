<?php
$servername = "localhost";
$username = "root";      // change if needed
$password = "your_password"; // change if needed
$database = "LibraryDB";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
