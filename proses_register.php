<?php
include 'koneksi.php';

// Cegah error jika file dibuka langsung
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $bio = $_POST['bio'] ?? '';

    // Validasi
    if ($name == '' || $email == '' || $password == '') {
        echo "Semua field wajib diisi!";
        exit;
    }

    // Enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, bio) 
            VALUES ('$name', '$email', '$password', '$bio')";

    $db->exec($sql);

    echo "Registrasi berhasil. <a href='login.php'>Login sekarang</a>";

} else {
    echo "Akses tidak valid!";
}
?>