<?php
$connection = new mysqli("localhost", "root", "", "hotel_managment_system");

if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}
?>