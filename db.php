<?php

$conn = new mysqli("localhost", "root", "", "business_rating_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>