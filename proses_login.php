<?php
session_start();
include "koneksi.php";

$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM data2 WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // --- PERUBAHAN DI SINI: Membandingkan password langsung ---
    if ($password === $user['password']) { // Membandingkan password tanpa hashing
    // --- AKHIR PERUBAHAN ---

        $_SESSION['username'] = $user['username'];
        $_SESSION['id_user']  = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['alamat']   = $user['alamat'];
        $_SESSION['hp']    = $user['hp'];

        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        header("Location: login.php?error=Password salah");
        exit();
    }
} else {
    header("Location: login.php?error=Email tidak terdaftar");
    exit();
}
?>
