<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    echo "<script>
            if (window.top && window.top.showNotification) {
                window.top.showNotification('Anda harus login untuk menambahkan produk ke keranjang.', 'error');
                if (window.top.closeProductDetailModal) {
                    window.top.closeProductDetailModal(); // Tutup modal detail produk
                }
            } else {
                // Fallback jika tidak dalam konteks iframe atau fungsi showNotification tidak tersedia
                alert('Anda harus login untuk menambahkan produk ke keranjang.');
                window.location.href = 'login.php'; // Redirect ke login jika SweetAlert tidak bisa tampil
            }
          </script>";
    exit();
}

$id_user = $_SESSION['id_user'];

if (isset($_POST["add"])) {
    $id_produk = $_POST["id_produk"];
    $nama_produk = $_POST["hidden_nama"];
    $harga_produk = $_POST["hidden_harga"];
    $foto_produk = $_POST["hidden_foto"];
    $jumlah_produk = intval($_POST["jumlah"]); 

    $query_kategori = $conn->prepare("SELECT k.nama_kategori FROM tb_produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id = ?");
    $query_kategori->bind_param("i", $id_produk);
    $query_kategori->execute();
    $result_kategori = $query_kategori->get_result();
    $produk_info = $result_kategori->fetch_assoc();
    $nama_kategori = strtolower($produk_info['nama_kategori'] ?? '');

    if ($nama_kategori == 'pakaian') {
        if (!isset($_POST['ukuran']) || empty($_POST['ukuran'])) {
            header('Location: detail_produk.php?id=' . $id_produk . '&status=error_size');
            exit();
        }
        $ukuran_produk = $_POST['ukuran'];
        $nama_produk_dengan_ukuran = $nama_produk . " (Ukuran: " . $ukuran_produk . ")";
    } else {
        $nama_produk_dengan_ukuran = $nama_produk; 
    }

    if (!isset($_SESSION["cart"][$id_user])) {
        $_SESSION["cart"][$id_user] = [];
    }

    $cart_item_key = $id_produk;
    if ($nama_kategori == 'pakaian') {
        $cart_item_key .= '_' . $ukuran_produk; 
    }

    if (isset($_SESSION["cart"][$id_user][$cart_item_key])) {
        $_SESSION["cart"][$id_user][$cart_item_key]['jumlah'] += $jumlah_produk;
    } else {
        $_SESSION["cart"][$id_user][$cart_item_key] = array(
            'id' => $id_produk,
            'nama' => $nama_produk_dengan_ukuran, 
            'harga' => $harga_produk,
            'foto' => $foto_produk,
            'jumlah' => $jumlah_produk,
            'ukuran' => ($nama_kategori == 'pakaian' ? $ukuran_produk : null) 
        );
    }

$current_cart_count = count($_SESSION["cart"][$id_user]);

header('Location: detail_produk.php?id=' . $id_produk . '&status=success_add&cart_count=' . $current_cart_count);
exit();

} else {
   header('Location: detail_produk.php?id=' . $id_produk . '&status=error_invalid_access');
   exit();
}
?>