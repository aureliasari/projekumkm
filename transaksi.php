<?php
session_start();
include "koneksi.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ambil semua data transaksi gabung dengan data user
$sql = "
    SELECT 
        t.id_transaksi,
        u.id AS id_user,
        u.nama,
        u.email,
        u.alamat,
        u.hp,
        t.total_harga,
        t.tanggal
    FROM tb_transaksi t
    JOIN data2 u ON t.id_pelanggan = u.id
    ORDER BY t.tanggal DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi</title>

    <!-- Bootstrap CDN -->    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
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
        /* Tabel */
        h2 {
            text-align: center;
            color: #ffe96a;
            text-shadow: 0 0 4px #ffef9d;
            margin-bottom: 20px;
        }

        /* Styling tabel */
/* Container tabel */
.table-container {
    width: 100%;
    overflow-x: auto;
    margin-top: 15px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(94, 53, 177, 0.5);
}

/* Tabel */
table {
    width: 100%;
    border-collapse: collapse; /* Supaya border rapi */
    min-width: 900px;
    background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
    border: 1px solid #5e35b1; /* Garis luar tabel */
}

/* Header tabel */
th {
    background-color: #2a1e52;
    color: #ffe76d;
    font-weight: bold;
    text-transform: uppercase;
    padding: 14px 10px;
    text-align: center;
    font-size: 14px;
    border: 1px solid #5e35b1; /* Garis antar kolom */
}

/* Isi tabel */
td {
    padding: 12px 10px;
    text-align: center;
    font-size: 13px;
    color: #fff;
    border: 1px solid #5e35b1; /* Garis antar sel */
    background-color: rgba(255, 255, 255, 0.04);
}

/* Warna baris bergantian */
tr:nth-child(even) td {
    background-color: rgba(255, 255, 255, 0.03);
}

/* Efek hover pada baris */
tr:hover td {
    background-color: rgba(255, 231, 109, 0.08);
    color: #ffe76d;
    transition: 0.2s ease-in-out;
}

/* Tombol detail */
/* Tombol Lihat Detail - Panjang & Ramping */
.btn-detail {
    display: inline-flex; /* Biar ikon & teks sejajar */
    align-items: center;
    justify-content: center;
    gap: 6px; /* Jarak ikon dan teks */
    padding: 2px 14px; /* Lebar kanan-kiri dibesarin */
    border-radius: 8px; /* Sudut elegan */
    background: linear-gradient(135deg, #00c9ff, #00ff99);
    color: #000000ff;
    font-weight: 500;
    text-decoration: none;
    font-size: 15px; /* Pas supaya kelihatan proporsional */
    line-height: 3;
    transition: all 0.25s ease-in-out;
    border: none;
    box-shadow: 0 0 6px rgba(106, 17, 203, 0.5);
    white-space: nowrap; /* Supaya teks nggak turun ke bawah */
}

/* Efek Hover */
.btn-detail:hover {
    background: linear-gradient(135deg, #00ff99, #00c9ff); 
    color: #ffffffff;
    transform: scale(1.03);
    box-shadow: 0 0 10px rgba(106, 17, 203, 0.7);
}

/* Ukuran ikon */
.btn-detail i {
    font-size: 14px;
}
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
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
            <a href="transaksi.php" class="list-group-item list-group-item-action active">
                <i class="fas fa-receipt me-2"></i> Transaksi
            </a>
            <a href="messege.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-envelope me-2"></i> Messege
            </a>
            <a href="logout.php" class="list-group-item list-group-item-action bg-dark text-white logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>

    <!-- Page content -->
    <div id="page-content-wrapper">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <button class="btn btn-dark" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <h5 class="ms-3 mb-0">Data Transaksi</h5>
                <div class="ms-auto">
                    <span class="me-3">Halo, <?= $_SESSION['username']; ?></span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container-fluid mt-4">
            <h2 style="color:#ffe76d; text-align:center;">
            <i class="fas fa-shopping-cart" style="color:#ffe76d;"></i> 
             Data Transaksi
            </h2>

            <div class="table-container">
            <table>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID User</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Total Harga</th>
                    <th>Tanggal & Waktu</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
    <td>#<?= htmlspecialchars($row['id_transaksi'] ?? '-'); ?></td>
    <td><?= htmlspecialchars($row['id_user'] ?? '-'); ?></td>
    <td><?= htmlspecialchars($row['nama'] ?? '-'); ?></td>
    <td><?= htmlspecialchars($row['email'] ?? '-'); ?></td>
    <td><?= htmlspecialchars($row['alamat'] ?? '-'); ?></td>
    <td><?= htmlspecialchars($row['hp'] ?? '-'); ?></td>
    <td>Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.'); ?></td>
    <td><?= isset($row['tanggal']) ? date('d F Y, H:i', strtotime($row['tanggal'])) : '-'; ?></td>
    <td>
        <a href="cetak.php?id_transaksi=<?= $row['id_transaksi']; ?>" class="btn-detail">
            <i class="fas fa-eye"></i> Lihat Invoice
        </a>
    </td>
</tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
                </div>

<!-- Scripts -->
<script>
    document.getElementById("menu-toggle").addEventListener("click", function () {
        document.getElementById("wrapper").classList.toggle("toggled");
    });
</script>
</body>
</html>
