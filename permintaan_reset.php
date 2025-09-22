<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- LOGIKA RESET PASSWORD DIGABUNGKAN DI SINI ---
// Tangani aksi proses permintaan reset (tandai sudah diproses)
if (isset($_GET['aksi'], $_GET['id'])) {
    $aksi = $_GET['aksi'];
    $id = intval($_GET['id']);

    if ($aksi === 'proses') {
        // Tandai permintaan sudah diproses
        $stmt = $conn->prepare("UPDATE tb_permintaan_reset SET status = 'processed' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        header("Location: permintaan_reset.php?status=proses_success");
        exit();
    } elseif ($aksi === 'reset_password') {
        // Reset password user dengan password random dan tandai permintaan sudah diproses
        $stmt = $conn->prepare("SELECT user_id FROM tb_permintaan_reset WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = $res->fetch_assoc();
        $stmt->close();

        if ($data) {
            $user_id = $data['user_id'];
            // Fungsi untuk generate password random (campuran angka dan huruf)
            function generateRandomPassword($length = 8) {
                $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $password = '';
                for ($i = 0; $i < $length; $i++) {
                    $password .= $chars[random_int(0, strlen($chars) - 1)];
                }
                return $password;
            }

            $new_password = generateRandomPassword(8);

            // Update password user (tanpa hashing sesuai permintaan)
            $stmt = $conn->prepare("UPDATE data2 SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $new_password, $user_id);
            $stmt->execute();
            $stmt->close();

            // Tandai permintaan sudah diproses
            $stmt = $conn->prepare("UPDATE tb_permintaan_reset SET status = 'processed' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            // Simpan password baru di session untuk ditampilkan
            $_SESSION['new_password'] = $new_password;
            $_SESSION['reset_request_id'] = $id;

            header("Location: permintaan_reset.php?status=reset_success");
            exit();
        }
    }
}
// --- AKHIR LOGIKA RESET PASSWORD ---

// Ambil semua permintaan reset yang belum diproses
$sql = "SELECT * FROM tb_permintaan_reset WHERE status = 'pending' ORDER BY requested_at DESC";
$result = $conn->query($sql);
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

    <title>Permintaan Reset Password</title>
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

        /* Specific styles for permintaan reset table */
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
            min-width: 700px;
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
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.3s ease-in-out;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            text-align: center;
            margin: 0 3px;
        }

        .action-links a.process-btn {
            background: linear-gradient(135deg, #00c2ff, #00ff99);
            color: #000;
        }

        .action-links a.process-btn:hover {
            background: linear-gradient(135deg, #00ff99, #00c2ff);
            color: #fff;
            transform: scale(1.05);
        }

        .action-links a.reset-btn {
            background: linear-gradient(135deg, #ff4e00, #ff9500);
            color: black;
        }

        .action-links a.reset-btn:hover {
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
            <a href="permintaan_reset.php" class="list-group-item list-group-item-action bg-dark text-white active">
                <i class="fas fa-key"></i> Permintaan Reset
            </a>
            <a href="produk2.php" class="list-group-item list-group-item-action">
                <i class="fas fa-box me-2"></i> Produk
            </a>
            <a href="transaksi.php" class="list-group-item list-group-item-action">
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

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <button class="btn btn-dark" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <h5 class="ms-3 mb-0">Permintaan Reset Password</h5>
                <div class="ms-auto">
                    <span class="me-3">Halo, <?= $_SESSION['username']; ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-4">
            <h2>Daftar Permintaan Reset Password</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Waktu Permintaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']); ?></td>
                                    <td><?= htmlspecialchars($row['username']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['requested_at']); ?></td>
                                    <td class="action-links">
                                        <a href="#" class="process-btn" data-id="<?= $row['id']; ?>">
                                            <i></i> Selesai
                                        </a>
                                        
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="color:#c7bfff; text-align:center;">Tidak ada permintaan reset password yang belum diproses.</td>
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

    // SweetAlert for status messages
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'proses_success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Permintaan reset password telah ditandai selesai.'
            }).then(() => {
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            });
        } else if (status === 'reset_success') {
            <?php
            if (isset($_SESSION['new_password'], $_SESSION['reset_request_id'])) {
                $new_pass = $_SESSION['new_password'];
                unset($_SESSION['new_password']);
                unset($_SESSION['reset_request_id']);
                echo "Swal.fire({
                    icon: 'success',
                    title: 'Password berhasil direset',
                    html: 'Password baru user: <strong>{$new_pass}</strong>',
                    confirmButtonText: 'Oke'
                }).then(() => { 
                    const newUrl = window.location.protocol + '//' + window.location.host + window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                });";
            }
            ?>
        }

        // SweetAlert for "Selesai" button confirmation
        document.querySelectorAll('.process-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const requestId = this.dataset.id;
                Swal.fire({
                    title: 'Tandai permintaan ini sudah diproses?',
                    text: "Permintaan ini akan ditandai sebagai selesai dan tidak akan muncul lagi di daftar.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Tandai Selesai!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `permintaan_reset.php?aksi=proses&id=${requestId}`;
                    }
                });
            });
        });

        // SweetAlert for "Reset" button confirmation
        document.querySelectorAll('.reset-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const requestId = this.dataset.id;
                Swal.fire({
                    title: 'Yakin ingin mereset password?',
                    text: "Password user akan direset dan permintaan ini ditandai selesai.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Reset Password!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `permintaan_reset.php?aksi=reset_password&id=${requestId}`;
                    }
                });
            });
        });
    });
</script>
</body>
</html>