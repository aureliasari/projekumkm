<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- LOGIKA RESET PASSWORD DIGABUNGKAN DI SINI ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'reset_password' && isset($_GET['id'])) {
    $id_user_to_reset = intval($_GET['id']);

    // Fungsi untuk generate password random (campuran angka dan huruf)
    function generateRandomPassword($length = 8) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }

    $random_password = generateRandomPassword(8); // Password random 8 karakter

    // Simpan password random ke database tanpa hashing (sesuai permintaan)
    $sql = "UPDATE data2 SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $random_password, $id_user_to_reset);

    if ($stmt->execute()) {
        // Simpan password baru di session untuk ditampilkan di SweetAlert
        $_SESSION['reset_password'] = $random_password;
        header("Location: user_show.php?status=reset_success");
    } else {
        header("Location: user_show.php?status=reset_failed");
    }
    $stmt->close();
    exit();
}
// --- AKHIR LOGIKA RESET PASSWORD ---

// Ambil semua user
$sql = "SELECT * FROM data2";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/style.css">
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
    min-height: 100vh;
    padding-top: 20px;
    box-shadow: 2px 0 20px rgba(0, 0, 0, 0.4);
    transition: margin 0.3s ease;
    position: relative;
    display: flex;
    flex-direction: column;
}

/* Tambahkan ini untuk memastikan wrapper utama mengisi tinggi viewport */
#wrapper {
    display: flex;
    min-height: 100vh;
}

#page-content-wrapper {
    flex: 1;
    background-color: #1a1446;
    padding: 30px;
    min-height: 100vh;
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
    color: #ff4e00 !important;
}

.logout-btn:hover {
    background-color: rgba(255, 165, 0, 0.1) !important;
    color: #ff4e00 !important;
    border-left: 5px solid #ff9500;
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

/* Specific styles for user table */
h2 {
    text-align: center;
    color: #ffe96a;
    text-shadow: 0 0 4px #ffef9d;
    margin-bottom: 20px;
}

/* Tabel utama */
table {
    margin: 0 auto;
    border-collapse: collapse;
    width: 100%;
    background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
    box-shadow: 0 0 20px rgba(94, 53, 177, 0.4);
    border-radius: 10px;
    overflow: hidden;
}

/* Garis tabel */
th, td {
    border: 1px solid #5e35b1;
    padding: 10px;
    text-align: center;
    color: #ffffff;
    vertical-align: middle;
}

/* Header tabel */
th {
    background-color: #2a1e52;
    color: #ffe96a;
    font-weight: bold;
}

/* Isi tabel */
td {
    background-color: rgba(255, 255, 255, 0.05);
    word-wrap: break-word;
    max-width: 250px;
}

/* Kolom tombol aksi */
td.action-links {
    text-align: center;
    white-space: nowrap;
}

/* Style umum untuk tombol aksi */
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

/* Tombol Reset Password */
.action-links a.reset-password-btn {
    background: linear-gradient(135deg, #00c9ff, #00ff99);
    color: #000;
}

.action-links a.reset-password-btn:hover {
    background: linear-gradient(135deg, #00ff99, #00c9ff);
    color: #fff;
    transform: scale(1.05);
}

/* Tombol Hapus (jika masih ingin mempertahankan) */
.action-links a.delete-user-btn {
    background: linear-gradient(135deg, #ff4e00, #ff9500);
    color: black;
}

.action-links a.delete-user-btn:hover {
    background: linear-gradient(135deg, #ff9500, #ff4e00);
    transform: scale(1.05);
    color: white;
}

/* Responsif untuk tabel */
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto;
    }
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
            <a href="user_show.php" class="list-group-item list-group-item-action active">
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
                <h5 class="ms-3 mb-0">Kelola user</h5>
                <div class="ms-auto">
                    <span class="me-3">Halo, <?= $_SESSION['username']; ?></span>
                </div>
            </div>
        </nav>
        <div class="container-fluid mt-4">
            <h2>Daftar Pengguna</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $result->fetch_assoc()) :
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td><?= htmlspecialchars($row['hp']); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td><?= htmlspecialchars($row['role']); ?></td>
                            <td class="action-links">
                                <a href="#" class="reset-password-btn" data-id="<?= $row['id']; ?>" data-username="<?= htmlspecialchars($row['username']); ?>">Reset Password</a>
                                <a href="#" class="delete-user-btn" data-id="<?= $row['id']; ?>">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    // Toggle sidebar
    document.getElementById("menu-toggle").addEventListener("click", function () {
        document.getElementById("wrapper").classList.toggle("toggled");
    });
    // SweetAlert for delete confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.delete-user-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const userId = this.dataset.id;
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Anda tidak akan bisa mengembalikan ini!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'user_delete.php?id=' + userId;
                    }
                });
            });
        });
        // SweetAlert for Reset Password confirmation
        const resetPasswordButtons = document.querySelectorAll('.reset-password-btn');
        resetPasswordButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const userId = this.dataset.id;
                const username = this.dataset.username;
                Swal.fire({
                    title: 'Yakin ingin mereset password?',
                    text: `Password untuk pengguna "${username}" akan direset.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Reset!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'user_show.php?aksi=reset_password&id=' + userId;
                    }
                });
            });
        });
        // SweetAlert for status messages (from user_delete.php or user_show.php)
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status === 'delete_success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pengguna berhasil dihapus.'
            });
        } else if (status === 'delete_failed') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal menghapus pengguna.'
            });
        } if (status === 'reset_success') {
            <?php if (isset($_SESSION['reset_password'])): ?>
                const newPassword = "<?= $_SESSION['reset_password']; ?>";
                <?php unset($_SESSION['reset_password']); ?>
            <?php else: ?>
                const newPassword = "(tidak tersedia)";
            <?php endif; ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `Password pengguna berhasil direset.<br>Password baru: <strong>${newPassword}</strong>`,
                confirmButtonText: 'Oke'
            });
        } else if (status === 'reset_failed') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal mereset password pengguna.'
            });
        }
    });
</script>
</body>
</html>