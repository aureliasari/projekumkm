<?php
session_start();
include "koneksi.php";

// --- PENTING: Atur Zona Waktu ---
date_default_timezone_set('Asia/Jakarta');

// Cek apakah user atau admin login
if (!isset($_SESSION['id_user']) && (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')) {
    header('location: login.php');
    exit();
}

// Jika user biasa, simpan id_user
$id_user = $_SESSION['id_user'] ?? null;
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$from_page = $_GET['from'] ?? 'index';

$id_transaksi = null;
$tanggal_transaksi_db = null;
$total_transaksi = 0;
$detail_transaksi = [];

// Jika ada id_transaksi di URL -> tampilkan invoice dari DB (view)
if (isset($_GET['id_transaksi'])) {
    $id_transaksi_dari_url = intval($_GET['id_transaksi']);

    // Ambil transaksi utama (admin boleh melihat semua, user hanya yang miliknya)
    if ($is_admin) {
        $query_transaksi_utama = $conn->prepare("SELECT * FROM tb_transaksi WHERE id_transaksi = ?");
        $query_transaksi_utama->bind_param("i", $id_transaksi_dari_url);
    } else {
        $query_transaksi_utama = $conn->prepare("SELECT * FROM tb_transaksi WHERE id_transaksi = ? AND id_pelanggan = ?");
        $query_transaksi_utama->bind_param("ii", $id_transaksi_dari_url, $id_user);
    }
    $query_transaksi_utama->execute();
    $result_transaksi_utama = $query_transaksi_utama->get_result();
    $data_transaksi_utama = $result_transaksi_utama->fetch_assoc();

    if (!$data_transaksi_utama) {
        header("Location: pesanan_saya.php?status=invalid_tx");
        exit();
    }

    $id_transaksi = $data_transaksi_utama['id_transaksi'];
    $tanggal_transaksi_db = $data_transaksi_utama['tanggal'];
    $total_transaksi = $data_transaksi_utama['total_harga'];

    // Ambil detail produk transaksi
    $query_detail = $conn->prepare("
        SELECT
            p.nama,
            p.harga,
            p.foto,
            td.jumlah
        FROM
            tb_detail td
        JOIN
            tb_produk p ON td.id_produk = p.id
        WHERE
            td.id_transaksi = ?
    ");
    $query_detail->bind_param("i", $id_transaksi);
    $query_detail->execute();
    $result_detail = $query_detail->get_result();

    while ($row_detail = $result_detail->fetch_assoc()) {
        $detail_transaksi[] = $row_detail;
    }

    // Ambil info pelanggan dari DB
    $nama_pelanggan = 'Pelanggan Tidak Dikenal';
    $email_pelanggan = 'email@tidaktersedia.com';
    $alamat_pelanggan = 'Alamat tidak tersedia';
    $hp_pelanggan = 'Tidak Tersedia';

    if (!empty($data_transaksi_utama['id_pelanggan'])) {
        $id_pelanggan = $data_transaksi_utama['id_pelanggan'];
        $user_query = $conn->prepare("SELECT nama, email, alamat, hp FROM data2 WHERE id = ?");
        $user_query->bind_param("i", $id_pelanggan);
        $user_query->execute();
        $res_user = $user_query->get_result()->fetch_assoc();

        $nama_pelanggan = $res_user['nama'] ?? $nama_pelanggan;
        $email_pelanggan = $res_user['email'] ?? $email_pelanggan;
        $alamat_pelanggan = $res_user['alamat'] ?? $alamat_pelanggan;
        $hp_pelanggan = $res_user['hp'] ?? $hp_pelanggan;
    }

} else {
    // --- Proses checkout dari keranjang ---
    $cart_user = $_SESSION['cart'][$id_user] ?? [];

    if (empty($cart_user)) {
        header("Location: cart.php?status=empty_cart&from=" . urlencode($from_page));
        exit();
    }

    // Hitung total harga
    foreach ($cart_user as $cart_item_key => $value) {
        $jumlah = (int) ($value['jumlah'] ?? 0);
        $harga  = (int) ($value['harga']  ?? 0);
        $total_transaksi += ($jumlah * $harga);
    }

    $tanggal_transaksi_db = date('Y-m-d H:i:s');

    // Mulai transaksi DB (InnoDB)
    $conn->begin_transaction();

    try {
        // 1) Cek stok untuk semua item (gunakan SELECT ... FOR UPDATE agar aman)
        foreach ($cart_user as $cart_item_key => $value) {
            $jumlah = (int) ($value['jumlah'] ?? 0);
            if ($jumlah < 1) continue;

            $pid_int = (int) ($value['id'] ?? explode('_', $cart_item_key)[0]);

            $cekStok = $conn->prepare("SELECT stok FROM tb_produk WHERE id = ? FOR UPDATE");
            $cekStok->bind_param("i", $pid_int);
            $cekStok->execute();
            $resultStok = $cekStok->get_result();
            $stokData = $resultStok->fetch_assoc();
            $stokTersedia = $stokData['stok'] ?? 0;
            $cekStok->close();

            if ($jumlah > $stokTersedia) {
                // Jika stok kurang -> rollback & redirect ke cart dengan status stok_kurang
                $conn->rollback();
                header("Location: cart.php?status=stok_kurang&from=" . urlencode($from_page));
                exit();
            }
        }

        // 2) Insert transaksi utama
        $stmt = $conn->prepare("INSERT INTO tb_transaksi (tanggal, id_pelanggan, total_harga) VALUES (?, ?, ?)");
        $stmt->bind_param('sii', $tanggal_transaksi_db, $id_user, $total_transaksi);
        $stmt->execute();
        $id_transaksi = $stmt->insert_id;
        $stmt->close();

        // 3) Masukkan tb_detail & update stok
        $stmtD = $conn->prepare("INSERT INTO tb_detail (id_transaksi, id_produk, jumlah) VALUES (?, ?, ?)");
        $updateStokStmt = $conn->prepare("UPDATE tb_produk SET stok = stok - ? WHERE id = ?");

        foreach ($cart_user as $cart_item_key => $value) {
            $jumlah = (int) ($value['jumlah'] ?? 0);
            if ($jumlah < 1) continue;

            $pid_int = (int) ($value['id'] ?? explode('_', $cart_item_key)[0]);

            $stmtD->bind_param('iii', $id_transaksi, $pid_int, $jumlah);
            $stmtD->execute();

            $updateStokStmt->bind_param('ii', $jumlah, $pid_int);
            $updateStokStmt->execute();

            // Kumpulkan data untuk invoice
            $detail_transaksi[] = [
                'nama' => $value['nama'],
                'harga' => $value['harga'],
                'jumlah' => $jumlah,
                'foto' => $value['foto']
            ];
        }

        $stmtD->close();
        $updateStokStmt->close();

        // Commit kalau semua sukses
        $conn->commit();

        // Kosongkan keranjang user
        unset($_SESSION['cart'][$id_user]);

        // Ambil info pelanggan dari session (dipakai untuk invoice)
        $nama_pelanggan = $_SESSION['nama'] ?? 'Pelanggan Tidak Dikenal';
        $email_pelanggan = $_SESSION['email'] ?? 'email@tidaktersedia.com';
        $alamat_pelanggan = $_SESSION['alamat'] ?? 'Alamat tidak tersedia';
        $hp_pelanggan = $_SESSION['hp'] ?? 'Tidak Tersedia';

    } catch (Exception $e) {
        // Rollback & redirect ke cart dengan error umum
        if ($conn->errno === 0) { // just a guard, but we'll rollback anyway
            $conn->rollback();
        } else {
            $conn->rollback();
        }
        header("Location: cart.php?status=tx_error&from=" . urlencode($from_page));
        exit();
    }
}

// Fungsi format rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Invoice Pembelian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; padding: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .invoice-container {
            max-width: 1800px;
            margin: 20px auto;
            padding: 30px;
            border: 1px solid #ddd;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }
        .invoice-header h1 {
            margin: 0;
            font-size: 2.5em;
            color: #333;
        }
        .invoice-details {
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #5e35b1;
            padding: 10px;
            text-align: center;
        }
        .invoice-table th {
            background: linear-gradient(to right, #29199dff, #54309dff);
            color: #fff;
            font-weight: bold;
        }
        .invoice-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            vertical-align: middle;
            margin-right: 10px;
        }
        .invoice-total {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .invoice-footer {
            text-align: center;
            font-size: 0.9em;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        .btn-action {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            text-decoration: none;
            color: #fff;
            transition: background-color 0.3s ease;
        }
        .btn-print {
            background-color: #007bff;
        }
        .btn-print:hover {
            background-color: #0056b3;
        }
        .btn-back {
            background-color: #6c757d;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
        .flex-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        @media print {
            body { background-color: #fff; }
            .invoice-container { box-shadow: none; border: none; }
            .flex-container, .invoice-footer { display: none; }
            .invoice-table th {
                background: #f9f9f9 !important;
                color: #333 !important;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>Detail Pembelian</h1>
        </div>

        <div class="invoice-details">
            <p><strong>Nomor Transaksi:</strong> #<?= htmlspecialchars($id_transaksi) ?></p>
            <p><strong>Tanggal:</strong> <?= date('d F Y, H:i', strtotime($tanggal_transaksi_db)) ?></p>
            <p><strong>Pelanggan:</strong> <?= htmlspecialchars($nama_pelanggan) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email_pelanggan) ?></p>
            <p><strong>No. HP:</strong> <?= htmlspecialchars($hp_pelanggan) ?></p>
            <p><strong>Alamat Pengiriman:</strong> <?= nl2br(htmlspecialchars($alamat_pelanggan)) ?></p>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detail_transaksi as $item): ?>
                    <tr>
                        <td>
                            <img src="img/<?= htmlspecialchars($item['foto']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                            <?= htmlspecialchars($item['nama']) ?>
                        </td>
                        <td><?= rupiah($item['harga']) ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td><?= rupiah($item['harga'] * $item['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="invoice-total">
            Total Pembelian: <?= rupiah($total_transaksi) ?>
        </div>

        <div class="invoice-footer">
            Terima kasih telah berbelanja!
        </div>
    </div>

    <div class="flex-container">
        <button onclick="window.print()" class="btn-action btn-print">
            <i class="fas fa-print"></i> Cetak Invoice
        </button>
        <a href="<?= $is_admin ? 'transaksi.php' : ($from_page == 'pesanan_saya' ? 'pesanan_saya.php' : 'cart.php') ?>" class="btn-action btn-back">
    <i class="fas fa-arrow-left"></i> Lain Kali
</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const fromPage = urlParams.get('from');

    <?php if (!$is_admin): ?>
    if (fromPage !== 'pesanan_saya') {
        Swal.fire({
            icon: 'success',
            title: 'Pembelian Berhasil!',
            text: 'Terima kasih telah berbelanja. Invoice Anda siap dicetak.',
            confirmButtonText: 'Oke',
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    }
    <?php endif; ?>
});
    </script>
</body>
</html>