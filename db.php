<?php
$conn = new mysqli("sql201.infinityfree.com", "if0_39865756", "a5eQ8hCrFd9OrfG", "if0_39865756_exclusive_access");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>