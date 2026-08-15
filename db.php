<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$dbname = "school_clinic_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}
?>

