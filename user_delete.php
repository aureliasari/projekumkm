<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "Akses ditolak.";
    exit();
}

$id = $_GET['id'];
$delete_query = $conn->query("DELETE FROM data2 WHERE id=$id");

if ($delete_query) {
    header("Location: user_show.php?status=delete_success"); // Tambahkan parameter status
} else {
    header("Location: user_show.php?status=delete_failed"); // Tambahkan parameter status untuk kegagalan
}
exit();
?>