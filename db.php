<?php
$conn = new mysqli('localhost', 'root', '', 'crop_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
