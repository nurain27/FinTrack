<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_config.php';

$user_id = isset($_POST['userId']) ? trim($_POST['userId']) : '';

if (empty($user_id)) {
    echo "ERROR: User ID kosong dari phone!";
    exit();
}

// 1. Dapatkan Monthly Budget dari table 'budgets' (Dah ditambah 's')
$budget_query = "SELECT amount FROM budgets WHERE user_id = '$user_id' LIMIT 1";
$budget_result = mysqli_query($conn, $budget_query);
$monthly_budget = 0;

if ($budget_result && mysqli_num_rows($budget_result) > 0) {
    $budget_row = mysqli_fetch_assoc($budget_result);
    $monthly_budget = $budget_row['amount'];
}

// 2. Dapatkan jumlah 'amount' dari table 'expenses'
$expense_query = "SELECT SUM(amount) AS total_spent FROM expenses WHERE user_id = '$user_id'";
$expense_result = mysqli_query($conn, $expense_query);
$spent = 0;

if ($expense_result) {
    $expense_row = mysqli_fetch_assoc($expense_result);
    $spent = $expense_row['total_spent'] ? $expense_row['total_spent'] : 0;
}

$remaining = $monthly_budget - $spent;

// Respon hantar balik ke App Inventor
echo "SUCCESS," . $monthly_budget . "," . $spent . "," . $remaining;

$conn->close();
?>