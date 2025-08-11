<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bakery_bliss";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
