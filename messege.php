<?php
session_start();
include "koneksi.php";

// Cek login dan role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil semua pesan dari database
// Gabungkan dengan tabel data2 untuk mendapatkan info user jika id_user tidak null
$sql = "
    SELECT 
        tp.id_pesan,
        tp.nama AS pengirim_nama,
        tp.email AS pengirim_email,
        tp.pesan,
        tp.tanggal_kirim,
        u.id AS user_id,
        u.nama AS user_nama,
        u.hp AS user_hp
    FROM tb_pesan tp
    LEFT JOIN data2 u ON tp.id_user = u.id
    ORDER BY tp.tanggal_kirim DESC
";
$result = $conn->query($sql);

// Handle delete message
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_pesan_to_delete = intval($_GET['id']);
    $stmt_delete = $conn->prepare("DELETE FROM tb_pesan WHERE id_pesan = ?");
    $stmt_delete->bind_param("i", $id_pesan_to_delete);
    if ($stmt_delete->execute()) {
        header("Location: messege.php?status=delete_success");
        exit();
    } else {
        header("Location: messege.php?status=delete_failed");
        exit();
    }
    $stmt_delete->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/style.css">


    <title>Manajemen Pesan Pelanggan</title>
    <style>
        /* CSS dari admin_dashboard.php dan user_show.php */
        body {
            font-family: 'Georgia', serif;
            background-color: #150c34;
            margin: 0;
            padding: 0;
            color: #ffffff;
        }

        /* Sidebar */
       #sidebar-wrapper {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            width: 250px;
            min-height: 100vh; /* Menggunakan min-height agar minimal setinggi viewport */
            padding-top: 20px;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.4);
            transition: margin 0.3s ease;
            position: relative; /* Penting untuk flexbox */
            display: flex; /* Menggunakan flexbox */
            flex-direction: column; /* Konten di sidebar akan tersusun vertikal */
        }

        /* Tambahkan ini untuk memastikan wrapper utama mengisi tinggi viewport */
        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        #page-content-wrapper {
            flex: 1; /* Memastikan konten utama mengisi sisa ruang */
            background-color: #1a1446;
            padding: 30px;
            min-height: 100vh; /* Memastikan konten utama minimal setinggi viewport */
        }

            .sidebar-heading {
            color: #ffe76d;
            text-shadow: 0 0 2px #ffe76d, 0 0 4px #ffef99;
            font-size: 1.3rem;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .list-group-item {
            background-color: transparent !important;
            color: #e0d3ff !important;
            border: none;
            font-size: 1rem;
            padding: 15px 25px;
            transition: all 0.2s ease-in-out;
        }

        .list-group-item:hover, .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #ffe76d !important;
            border-left: 5px solid #ffe76d;
        }

        .logout-btn {
            color: #ff4e00 !important; /* Merah terang */
        }

        .logout-btn:hover {
            background-color: rgba(255, 165, 0, 0.1) !important; /* Orange muda transparan */
            color: #ff4e00 !important; /* Tetap merah saat hover */
            border-left: 5px solid #ff9500; /* Garis tepi oranye */
        }

        /* Glow effect */
        .glow {
            box-shadow: 0 0 20px rgba(162, 68, 255, 0.8);
            transition: 0.3s ease-in-out;
        }

        .glow-text {
            color: #ffe76d;
            text-shadow: 0 0 2px #ffe76d, 0 0 4px #ffef99;
        }

        /* Page content */
        #page-content-wrapper {
            flex: 1;
            background-color: #1a1446;
            padding: 30px;
        }

        /* Navbar */
        .navbar {
            background-color: #471e9aff !important;
            box-shadow: 0 0px 1px rgba(0, 0, 0, 0.4);
            margin-bottom: 20px;
        }

        .navbar h5,
        .navbar span {
            color: #ffe76d;
            text-shadow: 0 0 0px #ffe76d, 0 0 4px #ffef99;
            font-weight: bold;
        }

        /* Toggle Button */
        #menu-toggle {
            background-color: #5e35b1;
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.2s;
        }

        #menu-toggle:hover {
            background-color: #7744e6;
        }

        /* Card Custom (tidak digunakan di user_show, tapi tetap disertakan untuk konsistensi) */
        .card {
            border: none;
            border-radius: 15px;
            padding: 20px;
            background: linear-gradient(to bottom right, #301eb5ff, #5d1cc5ff);
            color: #fff;
            box-shadow: 0 0 12px rgba(95, 39, 205, 0.5);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 0 20px rgba(255, 231, 109, 0.4);
        }

        .card h5 {
            font-size: 1.1rem;
            color: #ffe76d;
            text-shadow: 0 0 0px #ffe76d, 0 0 10px #ffe76d, 0 0 20px #ffef99;
        }

        .card .fs-4 {
            font-size: 1.8rem;
            font-weight: bold;
        }

                /* Toggle Sidebar CSS */
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -250px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #wrapper {
                flex-direction: column;
            }

            #sidebar-wrapper {
                width: 100%;
                height: auto;
                position: relative;
            }

            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }
        }

        /* Specific styles for message table */
        h2 {
            text-align: center;
            color: #ffe96a;
            text-shadow: 0 0 4px #ffef9d;
            margin-bottom: 20px;
        }
        
        .table-container {
            overflow-x: auto;
        }

        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 100%;
            min-width: 800px;
            background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
            box-shadow: 0 0 20px rgba(94, 53, 177, 0.4);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #5e35b1;
            padding: 10px;
            text-align: center;
            color: #ffffff;
            vertical-align: middle;
        }

        th {
            background-color: #2a1e52;
            color: #ffe96a;
            font-weight: bold;
        }

        td {
            background-color: rgba(255, 255, 255, 0.05);
            word-wrap: break-word;
            max-width: 250px;
        }

        td.action-links {
            text-align: center;
            white-space: nowrap;
        }

        .action-links a {
            display: inline-block;
            padding: 5px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.3s ease-in-out;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            text-align: center;
            margin: 0 3px;
        }

        .action-links a.delete-message-btn {
            background: linear-gradient(135deg, #ff4e00, #ff9500);
            color: black;
        }

        .action-links a.delete-message-btn:hover {
            background: linear-gradient(135deg, #ff9500, #ff4e00);
            transform: scale(1.05);
            color: white;
        }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
    <div id="sidebar-wrapper">
        <div class="text-white text-center py-4 d-flex flex-column align-items-center">
            <img src="img/medu.jpg" width="170" height="120" class="rounded-3 object-fit-cover border border-primary mb-2 glow">
            <h4 class="mb-0">Admin Panel</h4>
        </div>

        <div class="list-group list-group-flush px-2 mt-3">
            <a href="admin_dashboard.php" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="user_show.php" class="list-group-item list-group-item-action">
                <i class="fas fa-user-check me-2"></i> Pelanggan
            </a>
            <a href="permintaan_reset.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-key"></i> Permintaan Reset
            </a>
            <a href="produk2.php" class="list-group-item list-group-item-action">
                <i class="fas fa-box me-2"></i> Produk
            </a>
            <a href="transaksi.php" class="list-group-item list-group-item-action">
                <i class="fas fa-receipt me-2"></i> Transaksi
            </a>
            <a href="messege.php" class="list-group-item list-group-item-action active">
                <i class="fas fa-envelope me-2"></i> Messege
            </a>
            <a href="logout.php" class="list-group-item list-group-item-action logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <button class="btn btn-dark" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <h5 class="ms-3 mb-0">Pesan Pelanggan</h5>
                <div class="ms-auto">
                    <span class="me-3">Halo, <?= $_SESSION['username']; ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-4">
            <h2>Data Pesan Dari Pelanggan</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID PESAN</th>
                            <th>ID USER</th>
                            <th>NAMA LENGKAP</th>
                            <th>EMAIL</th>
                            <th>NO. HP</th>
                            <th>PESAN</th>
                            <th>TANGGAL & WAKTU</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id_pesan']); ?></td>
                                    <td><?= htmlspecialchars($row['user_id'] ?? 'Tamu'); ?></td>
                                    <td><?= htmlspecialchars($row['pengirim_nama']); ?></td>
                                    <td><?= htmlspecialchars($row['pengirim_email']); ?></td>
                                    <td><?= htmlspecialchars($row['user_hp'] ?? '-'); ?></td>
                                    <td style="text-align: left; max-width: 300px;"><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                                    <td><?= date('d F Y, H:i', strtotime($row['tanggal_kirim'])); ?></td>
                                    <td class="action-links">
                                        <a href="#" class="delete-message-btn" data-id="<?= $row['id_pesan']; ?>">
                                            <i></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">Tidak ada pesan dari pelanggan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar
    document.getElementById("menu-toggle").addEventListener("click", function () {
        document.getElementById("wrapper").classList.toggle("toggled");
    });

    // SweetAlert for delete confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.delete-message-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const messageId = this.dataset.id;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Pesan ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'messege.php?aksi=hapus&id=' + messageId;
                    }
                });
            });
        });

        // SweetAlert for status messages
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'delete_success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pesan berhasil dihapus.'
            });
        }
                if (status === 'delete_success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pesan berhasil dihapus.'
            });
        } else if (status === 'delete_failed') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Pesan gagal dihapus. Silakan coba lagi.'
            });
        }
    });
</script>
</body>
</html>