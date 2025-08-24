<?php
$host = "localhost"; 
$user = "root";       // your DB username
$pass = "root"; // your DB password
$db   = "u349494272_vision";     // your DB name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
