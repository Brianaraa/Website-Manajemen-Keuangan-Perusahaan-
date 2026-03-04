<?php
session_start();

include 'koneksi.php'; // Menggunakan koneksi dari file koneksi.php

if (isset($_POST['login'])) {
    // Ambil data dari form login
    $username = mysqli_real_escape_string($konek, $_POST['username']);
    $password = mysqli_real_escape_string($konek, $_POST['password']);

    // Query untuk mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($konek, $query);

    if (mysqli_num_rows($result) > 0) {
        // User ditemukan
        $user = mysqli_fetch_assoc($result);

        // Validasi password
        if ($password === $user['password']) { // Gunakan password_verify jika password di-hash
            // Login berhasil
            $_SESSION['username'] = $username;
            $_SESSION['status'] = "login";
            header("Location: ../dashboard.php");
            exit();
        } else {
            // Password salah
            $_SESSION['error'] = "Password salah!";
            header("Location: ../muka.php");
            exit();
        }
    } else {
        // Username tidak ditemukan
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: ../muka.php");
        exit();
    }
}
?>
