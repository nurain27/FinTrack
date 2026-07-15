<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_config.php';

$user_id = isset($_POST['userId']) ? trim($_POST['userId']) : '';
$amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';

if (empty($user_id) || empty($amount)) {
    echo "ERROR: Data userId atau amount kosong!";
    exit();
}

// 1. Semak dulu user ni dah pernah set bajet ke belum (Dah tukar ke 'budgets')
$check_query = "SELECT budget_id FROM budgets WHERE user_id = '$user_id' LIMIT 1";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    // Kemas kini nilai sedia ada (Dah tukar ke 'budgets')
    $query = "UPDATE budgets SET amount = '$amount' WHERE user_id = '$user_id'";
} else {
    // Masukkan baris baru kalau user baru first time set bajet (Dah tukar ke 'budgets')
    $query = "INSERT INTO budgets (user_id, amount) VALUES ('$user_id', '$amount')";
}

if (mysqli_query($conn, $query)) {
    echo "SUCCESS";
} else {
    echo "ERROR: Gagal kemas kini bajet! " . mysqli_error($conn);
}

$conn->close();
?>