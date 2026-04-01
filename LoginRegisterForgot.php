<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "AgiLens");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$message = "";

/* ================= REGISTER ================= */
if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {
        $message = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO users (nama, email, password)
        VALUES ('$nama', '$email', '$password')");

        $message = "Registrasi berhasil! Silakan login.";
    }
}

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user['nama'];

        header("Location: src/dashboard/konten.html");
        exit;
    } else {
        $message = "Email atau password salah!";
    }
}

/* ================= FORGOT ================= */
if (isset($_POST['forgot'])) {
    $email = $_POST['email'];

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {
        $message = "Simulasi: Link reset password dikirim ke email.";
    } else {
        $message = "Email tidak ditemukan.";
    }
}
?>