<?php
// 1. Sambungkan ke Database (Tukar nama db kalau lain)
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "fintrack_db";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Tangkap data yang dihantar oleh MIT App Inventor (Block join kau tadi)
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// 3. Semak kalau ada input yang kosong
if(empty($name) || empty($email) || empty($password)){
    echo "Sila isi semua maklumat!";
    exit();
}

// 4. Semak kalau email dah pernah didaftarkan
$checkEmail = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($checkEmail);

if($result->num_rows > 0) {
    echo "Email ini telah didaftarkan!";
} else {
    // 5. Encrypt password (supaya admin tak boleh intip password user)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. Masukkan data ke dalam table 'users'
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        // Ini perkataan KRIATIKAL yang ditunggu oleh block MIT App Inventor kau!
        echo "SUCCESS"; 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>