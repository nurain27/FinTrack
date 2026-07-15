<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "fintrack_db";

// Sambung ke database
$conn = new mysqli($host, $user, $password, $dbname);

// Semak sambungan
if ($conn->connect_error) {
    die("Sambungan gagal: " . $conn->connect_error);
}
?>