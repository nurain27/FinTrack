<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_config.php';

// Ambil data dari App Inventor
$user_id = isset($_POST['userId']) ? trim($_POST['userId']) : '';
$amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$date = isset($_POST['date']) ? trim($_POST['date']) : ''; // Format: YYYY-MM-DD

if (empty($user_id) || empty($amount) || empty($category)) {
    echo "ERROR: Data tidak lengkap!";
    exit();
}

// Masukkan data ikut struktur image_c25e07.png (expense_id tak payah sebab dah Auto Increment)
$query = "INSERT INTO expenses (user_id, amount, category, description, date) 
          VALUES ('$user_id', '$amount', '$category', '$description', '$date')";

if (mysqli_query($conn, $query)) {
    echo "SUCCESS";
} else {
    echo "ERROR: Gagal simpan ke database. " . mysqli_error($conn);
}

$conn->close();
?>