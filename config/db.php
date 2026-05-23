<?php
$conn = new mysqli("localhost", "root", "", "transorg");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>