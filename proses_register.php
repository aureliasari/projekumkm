<?php
include "koneksi.php";

$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$hp       = mysqli_real_escape_string($conn, $_POST['hp']);
$alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);

// Cek apakah username atau email sudah ada
$cek = mysqli_query($conn, "SELECT * FROM data2 WHERE username='$username' OR email='$email'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?status=duplikat");
    exit();
}

// Simpan data
$simpan = mysqli_query(
    $conn,
    "INSERT INTO data2 (nama, alamat, hp, username, password, email)
     VALUES ('$nama', '$alamat', '$hp', '$username', '$password', '$email')"
);

if ($simpan) {
    header("Location: register.php?status=sukses");
} else {
    header("Location: register.php?status=gagal");
}
exit();
?>
