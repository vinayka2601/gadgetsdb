<?php

$conn = new mysqli('localhost', 'root', '', 'Vinayka');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

?>