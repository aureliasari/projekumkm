<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include('koneksi.php');

// Definisikan variabel $aksi
$aksi = isset($_GET['aksi']) ?  $_GET['aksi'] : '';

// Hapus produk
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM tb_produk WHERE id='$id'");
    if ($hapus) {
        header("Location: produk2.php?status=hapus_berhasil");
        exit;
    }
}

// Tambah produk baru
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $path = "img/" . $foto;
    move_uploaded_file($tmp, $path);

    $simpan = mysqli_query(
    $conn,
    "INSERT INTO tb_produk(nama, harga, stok, foto, id_kategori, deskripsi)
     VALUES('$nama','$harga','$stok','$foto','$id_kategori','$deskripsi')"
     );
    if ($simpan) {
        header("Location: produk2.php?status=tambah_berhasil");
        exit;
    } else {
        header("Location: produk2.php?status=tambah_gagal");
        exit;
    }
}   

// Edit produk
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['foto']['name']) {
        $foto = $_FILES['foto']['name'];
        $path = "img/" . $foto;
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, $path);
        $query = "UPDATE tb_produk SET nama='$nama', harga='$harga', stok='$stok', id_kategori='$id_kategori', deskripsi='$deskripsi', foto='$foto' WHERE id='$id'";
    } else {
       $query = "UPDATE tb_produk 
          SET nama='$nama', harga='$harga', stok='$stok', id_kategori='$id_kategori', deskripsi='$deskripsi' 
          WHERE id='$id'";
    }

    $update = mysqli_query($conn, $query);

    if ($update) {
        header("Location: produk2.php?status=edit_berhasil");
        exit;
    }
}

// Ambil data produk yang akan diedit
$isEdit = $aksi == 'edit';
$dataEdit = null;

if ($isEdit) {
    $id = $_GET['id'];
    $editQuery = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id='$id'");
    $dataEdit = mysqli_fetch_assoc($editQuery);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CDN -->    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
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

        /* Card Custom */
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

        /* Specific styles for forms and tables in produk2.php */
        .form-control, .form-select, .table {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            color: #e0d3ff; /* Light text color */
            border: 1px solid #5e35b1; /* Border color */
        }

        .form-control {
            color: #ffffff !important; /* Warna teks putih saat mengetik */
        }

        .form-control:focus {
            color: #ffffff !important; /* Tetap putih saat fokus */
        }


        .form-control::placeholder {
            color: #c7bfff; /* Placeholder color */
        }

        .form-label {
            color: #ffe76d; /* Label color */
        }

        .form-select {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            color: #e0d3ff;
            border: 1px solid #5e35b1;
        }

        .form-select:focus {
            background-color: #2c1e77;
            color: #e0d3ff;
            box-shadow: 0 0 5px #5e35b1;
            border-color: #7744e6;
        }

        .form-select option {
            background-color: #1a1446;
            color: #e0d3ff;
        }

        /* Styling khusus input file */
        input[type="file"]::file-selector-button {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            color: #ffe76d;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            font-family: 'Georgia', serif;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #7744e6;
        }

        input[type="file"] {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            color: #e0d3ff;
            border: 1px solid #5e35b1;
        }



       

        /* Efek animasi tombol Edit dan Hapus */
.btn-warning,
.btn-danger {
    transition: all 0.3s ease-in-out;
    transform: scale(1);
    color: #0f0a24 !important; /* default teks */
}

/* Hover animasi */
.btn-warning:hover,
.btn-danger:hover {
    transform: scale(1.05); /* efek ngembang */
    color: #ffffff !important; /* teks jadi putih */
}


        .table-bordered {
            border-color: #5e35b1; /* Border color for table cells */
        }

        .table-dark th {
            background: linear-gradient(160deg, #301eb5ff, #5e35b1);
            color: #ffe76d; /* Yellow text for header */
        }

        .table-dark tbody tr:hover {
            background-color: #3a2a8a; /* Slightly lighter dark on hover */
        }

        .btn-info {
            background-color: #00e5ff !important; /* Light blue for edit */
            color: #0f0a24 !important;
            border-color: #00e5ff !important;
        }

        .btn-info:hover {
            background-color: #92fe9d !important; /* Greenish blue on hover */
            border-color: #92fe9d !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff4e00, #ff9500);
            color: #000000ff !important;
            
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ff4e00, #ff9500);
            border-color: #ff9500 !important;
        }

        .table-description {
            max-width: 200px; 
            word-wrap: break-word; 
            white-space: normal;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-dark border-end" id="sidebar-wrapper">
        <div class="text-white text-center py-4 d-flex flex-column align-items-center">
            <img src="img/medu.jpg" width="170" height="120" class="rounded-3 object-fit-cover border border-primary mb-2 glow">
            <h4 class="mb-0">Admin Panel</h4>
        </div>

        <div class="list-group list-group-flush px-2 mt-3">
            <a href="admin_dashboard.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="user_show.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-user-check me-2"></i> Pelanggan
            </a>
            <a href="permintaan_reset.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-key"></i> Permintaan Reset
            </a>
            <a href="produk2.php" class="list-group-item list-group-item-action bg-dark text-white active">
                <i class="fas fa-box me-2"></i> Produk
            </a>
            <a href="transaksi.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-receipt me-2"></i> Transaksi
            </a>
            <a href="messege.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-envelope me-2"></i> Messege
            </a>
            <!-- UBAH BARIS INI -->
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
                <h5 class="ms-3 mb-0">Manajemen Produk</h5>
                <div class="ms-auto">
                    <span class="me-3">Halo, <?= $_SESSION['username']; ?></span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container mt-4">
            <h3 class="glow-text mb-3">Tambah Produk Baru</h3>
            <form method="post" enctype="multipart/form-data" class="mb-5 p-4 rounded" style="background-color: #1a1446; border: 1px solid #5e35b1;">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $dataEdit['id'] ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Produk</label>
        <input type="text" id="nama" name="nama" class="form-control" value="<?= $isEdit ? $dataEdit['nama'] : '' ?>" required>
    </div>
    <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" id="harga" name="harga" class="form-control" value="<?= $isEdit ? $dataEdit['harga'] : '' ?>" required>
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" class="form-control" value="<?= $isEdit ? $dataEdit['stok'] : '' ?>" required>
    </div>
    <div class="mb-3">
        <label for="foto" class="form-label">Foto <?= $isEdit ? '(biarkan kosong jika tidak diubah)' : '' ?></label>
        <input class="form-control" type="file" id="foto" name="foto">
    </div>
    <div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <select class="form-select" id="kategori" name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php
        $kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
        while ($row = mysqli_fetch_assoc($kategori)) {
            $selected = ($isEdit && isset($dataEdit['id_kategori']) && $dataEdit['id_kategori'] == $row['id_kategori']) ? 'selected' : '';
            echo "<option value='".$row['id_kategori']."' $selected>".$row['nama_kategori']."</option>";
        }
        ?>
    </select>
    </div>
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi Produk</label>
        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" required><?= $isEdit ? $dataEdit['deskripsi'] : '' ?></textarea>
    </div>
    <button type="submit" name="<?= $isEdit ? 'update' : 'tambah' ?>" class="btn btn-warning fw-bold px-4"><?= $isEdit ? 'Update Produk' : 'Tambah Produk' ?></button>
</form>


            <h3 class="glow-text mb-3">Daftar Produk</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-dark table-hover mt-3">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Gambar</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php
                        include('koneksi.php');

                        if ($aksi == "edit")    {
                            $id = $_GET['id'];
                            $result = mysqli_query(
                                $conn,
                                "SELECT * FROM tb_produk WHERE id='$id' "
                            );               
                            while($data = mysqli_fetch_assoc($result)) {
                                $nama = $data['nama'];
                                $harga = $data['harga'];
                                $stok = $data['stok'];
                                $kategori = $data['kategori'];
                                $foto = $data['foto'];
                                $deskripsi = $data['deskripsi'];
                            }
                        }
                        

                        // Tampilkan produk
                        $no = 1;
                        $result = mysqli_query($conn, "
                                  SELECT p.id, p.nama, p.harga, p.stok, p.foto, p.deskripsi, k.nama_kategori
                                  FROM tb_produk p
                                  LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
                                  ");
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                  <td>{$no}</td>
                                  <td>{$row['nama']}</td>
                                  <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                  <td>{$row['stok']}</td>
                                  <td><img src='img/{$row['foto']}' width='60' class='rounded'></td>
                                  <td>{$row['nama_kategori']}</td>
                                  <td class='table-description'>{$row['deskripsi']}</td>
                                  <td>
                                  <a href='produk2.php?aksi=edit&id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                  <a href='produk2.php?aksi=hapus&id={$row['id']}' class='btn btn-sm btn-danger btn-hapus' data-id='{$row['id']}'>Hapus</a>
                                  </td>
                                  </tr>";
                                $no++;
                                }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script><script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script><script src="dashboard.js"></script>

<!-- SweetAlert2 Hapus Konfirmasi -->
<script>
document.querySelectorAll('.btn-danger').forEach(function(button) {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Yakin ingin menghapus produk ini?',
            text: "Data tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `produk2.php?aksi=hapus&id=${id}`;
            }
        });
    });
});
</script>

<!-- SweetAlert2 Notifikasi Status -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    if (status === 'hapus_berhasil') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil dihapus.'
        });
    } else if (status === 'tambah_berhasil') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil ditambahkan.'
        });
    } else if (status === 'tambah_gagal') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menambahkan produk.'
        });
    } else if (status === 'edit_berhasil') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data produk berhasil diperbarui.'
        });
    }
});
</script>

<script>
    // Toggle sidebar
    document.getElementById("menu-toggle").addEventListener("click", function () {
        document.getElementById("wrapper").classList.toggle("toggled");
    });
    
</script>
</body>
</html>

