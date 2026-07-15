<?php
include 'db_config.php';

// Terima data daripada MIT App Inventor (melalui kaedah POST)
$email = isset($_POST['email']) ? $_POST['email'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    echo "Sila isi semua medan!";
    exit();
}

// Semak sama ada emel wujud dalam database
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // UBAH KAT SINI JIR: Guna password_verify sebab register.php kau dah encrypt password tu
    if (password_verify($password, $row['password'])) {
        // Jika betul, hantar respons sukses dan sekali dengan user_id dia
        echo "SUCCESS," . $row['user_id'] . "," . $row['name'];
    } else {
        echo "Password salah!";
    }
} else {
    echo "Emel tidak berdaftar!";
}

$conn->close();
?>