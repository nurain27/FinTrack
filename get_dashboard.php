<?php
include 'db_config.php';

$user_id = isset($_POST['userId']) ? $_POST['userId'] : '';

if (empty($user_id)) {
    echo "ERROR,User ID tidak sah!";
    exit();
}

// 1. Ambil data Monthly Budget
$query_budget = "SELECT amount FROM budgets WHERE user_id = '$user_id' LIMIT 1";
$result_budget = $conn->query($query_budget);
$monthly_budget = 0;
if ($result_budget && $result_budget->num_rows > 0) {
    $row_budget = $result_budget->fetch_assoc();
    $monthly_budget = floatval($row_budget['amount']);
}

// 2. Ambil jumlah perbelanjaan (Total Expense)
$query_expense = "SELECT SUM(amount) AS total_spent FROM expenses WHERE user_id = '$user_id'";
$result_expense = $conn->query($query_expense);
$total_expense = 0;
if ($result_expense && $result_expense->num_rows > 0) {
    $row_expense = $result_expense->fetch_assoc();
    if ($row_expense['total_spent'] !== null) {
        $total_expense = floatval($row_expense['total_spent']);
    }
}

$current_balance = $monthly_budget - $total_expense;
$remaining_budget = $monthly_budget - $total_expense;

// 3. Ambil 5 data expense paling terbaru (Recent Transactions) tanpa date
$query_recent = "SELECT category, amount FROM expenses WHERE user_id = '$user_id' ORDER BY expense_id DESC LIMIT 5";
$result_recent = $conn->query($query_recent);
$transactions_list = array();

if ($result_recent && $result_recent->num_rows > 0) {
    while($row = $result_recent->fetch_assoc()) {
        // Format: Food - RM50
        $transactions_list[] = $row['category'] . " - RM " . $row['amount'];
    }
}

// Gabungkan senarai tadi guna simbol pipe |
$transactions_string = implode("|", $transactions_list);
if(empty($transactions_string)) {
    $transactions_string = "No transaction recorded";
}

// Hantar respon balik ke App Inventor (index 7 ialah list transaction)
echo "SUCCESS," . $current_balance . "," . $monthly_budget . "," . $total_expense . "," . $monthly_budget . "," . $remaining_budget . "," . $transactions_string;

$conn->close();
?>