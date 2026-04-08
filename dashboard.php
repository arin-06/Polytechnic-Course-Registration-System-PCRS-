<?php
$conn = new mysqli("localhost", "root", "", "pcrs", 3308);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
?>