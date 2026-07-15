<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_config.php';

$user_id = isset($_POST['userId']) ? trim($_POST['userId']) : '';

if (empty($user_id)) {
    echo "ERROR: User ID kosong dari phone!";
    exit();
}

// Tukar kepada 'name' ikut image_c25d6f.png
$query = "SELECT name, email FROM users WHERE user_id = '$user_id' LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    // Pulangkan 'name' dan 'email'
    echo "SUCCESS," . $row['name'] . "," . $row['email'];
} else {
    echo "ERROR: User ID ($user_id) tiada dalam database!";
}

$conn->close();
?>