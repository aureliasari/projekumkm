<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$email_session = $_SESSION['email'];

// Ambil data user dari database
$sql = "SELECT * FROM data2 WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email_session);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Hitung jumlah jenis item di keranjang untuk user yang sedang login
$current_cart_count = 0;
if (isset($_SESSION['id_user']) && isset($_SESSION['cart'][$_SESSION['id_user']])) {
    // Cukup hitung berapa banyak item unik (kunci array) di keranjang
    $current_cart_count = count($_SESSION['cart'][$_SESSION['id_user']]);
}

// Update profil jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $nama     = $_POST['nama'];
    $hp       = $_POST['hp'];
    $alamat   = $_POST['alamat'];
    $password = $_POST['password'];

    // Gunakan email dari sesi, bukan dari POST
    $email_to_update = $email_session;

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE data2 SET username=?, nama=?, hp=?, alamat=?, password=? WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $username, $nama, $hp, $alamat, $hashed_password, $email_to_update);
    } else {
        $sql = "UPDATE data2 SET username=?, nama=?, hp=?, alamat=? WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $username, $nama, $hp, $alamat, $email_to_update);
    }

    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        $_SESSION['nama']     = $nama;
        $_SESSION['hp']       = $hp;
        $_SESSION['alamat']   = $alamat;

        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Profil berhasil diperbarui.',
                        confirmButtonColor: '#5e35b1'
                    }).then(() => {
                        window.location='index.php';
                    });
                });
              </script>";
    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat memperbarui profil.',
                        confirmButtonColor: '#5e35b1'
                    });
                });
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kontak Kami - ShopEase</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Georgia&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      font-family: 'Georgia', serif;
      background-color: #0f0a24;
      color: #e2dbff;
    }

     .main-content-padding {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 80px;
    padding: 70px;
    background: #0f0a24;
    border-radius: 12px;
    max-width: 1500px;
    margin: auto;
    flex-wrap: wrap;
    flex-grow: 1;
    }

    /* Removed cart-drawer related styles */
    .modal {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s, visibility 0.3s;
    }
    .modal.active {
        opacity: 1;
        visibility: visible;
    }
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    ::-webkit-scrollbar {
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #1a1446;
    }
    ::-webkit-scrollbar-thumb {
        background: #431b9a;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #5e35b1;
    }

    html {
        scroll-behavior: smooth;
    }

    .profile-left {
        text-align: left;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-start;
        margin-top: 10px;
    }

    .profile-left i {
        font-size: 100px;
        background: linear-gradient(45deg, #00c9ff, #92fe9d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 14px;
    }

    .profile-left h4 {
        font-size: 2.6rem;
        color: #ffe76d;
        margin-bottom: 8px;
        font-weight: bold;
        text-align: left;
    }

    .profile-info {
        text-align: left;
        margin-top: 6px;
        padding-left: 0;
    }

    .profile-info p {
    color: #e0d3ff;
    line-height: 1.5;
    margin: 6px 0;
    font-size: 1.15rem;
    word-wrap: break-word;
    white-space: normal;
    max-width: 480px;
    overflow-wrap: break-word;
}

    .profile-right {
        flex: 1.8;
        padding-left: 20px;
        max-width: 600px;
    }

    .profile-right h3 {
        font-size: 1.8rem;
        color: #ffe76d;
        text-align: center;
        margin-bottom: 20px;
        text-shadow: 0 0 4px #ffef99;
    }

    .profile-right label {
        color: #ffe76d;
        margin-bottom: 5px;
        display: block;
        font-size: 1rem;
    }

    .profile-right input,
    .profile-right textarea {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid #4a23ab;
        color: #fff;
        padding: 10px;
        border-radius: 6px;
        width: 100%;
        margin-bottom: 15px;
        font-size: 1rem;
    }

    .profile-right input::placeholder,
    .profile-right textarea::placeholder {
        color: #c7bfff;
    }

    .profile-right button {
        background: linear-gradient(to right, #00c9ff, #92fe9d);
        border: none;
        color: #150c34;
        font-weight: bold;
        padding: 12px;
        width: 100%;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
        font-size: 1.1rem;
    }

    .profile-right button:hover {
        background: linear-gradient(to right, #92fe9d, #00c9ff);
        color: white;
        transform: scale(1.03);
    }

    @media (max-width: 768px) {
        .main-content-padding {
            gap: 20px;
            padding: 20px;
        }
        .profile-left {
            border-right: none;
            border-bottom: 2px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
            align-items: center;
        }
        .profile-right {
            padding-left: 0;
            max-width: 100%;
        }
    }

        .input-lock {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-lock input {
            flex: 1;
            padding-right: 35px;
        }
        .lock-icon {
            position: absolute;
            right: 10px;
            top: 40%;
            transform: translateY(-50%);
             color: #ffe76d;
            font-size: 18px;
        }

        .lock-msg {
            color: #ff4f6d;
            font-size: 13px;
            margin-top: 3px;
            margin-bottom: 10px;
        }

        .editable-input[readonly] {
            background: rgba(255,255,255,0.08);
            border: 1px dashed #888;
            color: #aaa !important;
            cursor: not-allowed;
        }


    .profile-drawer {
        transform: translateX(100%);
        transition: transform 0.3s ease-in-out;
    }
    .profile-drawer.active {
        transform: translateX(0);
    }

    .profile-drawer .logout-btn-profile {
        background: linear-gradient(to right, #ff4e00, #ff9500);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .profile-drawer .logout-btn-profile:hover {
        background: linear-gradient(to right, #ff9500, #ff4e00);
        transform: scale(1.02);
        box-shadow: 0 0 10px rgba(255, 149, 0, 0.5);
    }
  </style>
</head>
<body class="font-serif">

  <!-- Navbar -->
  <nav class="bg-[#1a1446] shadow-lg fixed w-full z-10 border-b-2 border-[#5e35b1]">
      <div class="container mx-auto px-4 py-3">
          <div class="flex justify-between items-center">
              <!-- Logo -->
              <div class="flex items-center">
                  <img src="img/logo.jpg" alt="Logo ShopEase" class="h-10 mr-2 rounded-full border border-[#00e5ff]">
                  <span class="text-2xl font-bold text-[#ffe76d] drop-shadow-md">Médubleu</span>
              </div>

              <!-- Menu Desktop -->
              <div class="hidden md:flex space-x-8">
                  <a href="index.php" class="text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium">Beranda</a>
                  <a href="produk.php" class="text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium">Produk</a>
                  <a href="index.php#tentang" class="text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium">Tentang</a>
                  <a href="kontak.php" class="text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium">Kontak</a>
              </div>

              <!-- Search and Icons -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block relative">
                         <form action="produk.php" method="GET" class="flex items-center">
                        <input type="text" name="search" placeholder="Cari produk..." 
                                class="border border-[#00e5ff] rounded-full py-2 px-4 pl-10 w-64 bg-[#150c34] text-[#ffffff] placeholder-[#c7bfff] focus:outline-none focus:ring-2 focus:ring-[#00e5ff]"
                                value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>">
                            <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#e0d3ff] hover:text-[#00e5ff]">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    
                  <!-- Changed cart button to link directly to cart.php -->
    <a href="cart.php?from=edit_profil" class="relative p-2 text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300">
        <i class="fas fa-shopping-cart text-xl"></i>
        <span id="cart-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-sans"><?= $current_cart_count; ?></span>
    </a>
    
                  <!-- Tombol Profile/Login -->
                  <button id="profile-btn" class="p-2 text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300">
                      <i class="fas fa-user-circle text-xl"></i>
                  </button>
                  <button class="md:hidden p-2 text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300" id="menu-btn">
                      <i class="fas fa-bars text-xl"></i>
                  </button>
              </div>
          </div>
      </div>
  </nav>

  <!-- Mobile Menu (Hidden by default, shown when menu-btn is clicked) -->
<div id="mobile-menu" class="md:hidden fixed inset-x-0 top-[64px] bg-[#1a1446] shadow-lg z-10 hidden border-b-2 border-[#5e35b1] py-4">
    <div class="container mx-auto px-4">
        <ul class="flex flex-col space-y-4 text-center">
            <li><a href="index.php" class="block text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium text-lg py-2">Beranda</a></li>
            <li><a href="produk.php" class="block text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium text-lg py-2">Produk</a></li>
            <li><a href="index.php#tentang" class="block text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium text-lg py-2">Tentang</a></li>
            <li><a href="kontak.php" class="block text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300 font-medium text-lg py-2">Kontak</a></li>
            <!-- Search bar for mobile -->
            <li class="mt-4">
                <form action="produk.php" method="GET" class="flex items-center relative">
                    <input type="text" name="search" placeholder="Cari produk..." 
                           class="border border-[#00e5ff] rounded-full py-2 px-4 pl-10 w-full bg-[#150c34] text-[#ffffff] placeholder-[#c7bfff] focus:outline-none focus:ring-2 focus:ring-[#00e5ff]"
                           value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#e0d3ff] hover:text-[#00e5ff]">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

<div class="main-content-padding flex items-start justify-center min-h-screen pt-20">

            <!-- Profil Kiri -->
<div class="profile-left flex items-center">
    <i class="fas fa-user-circle"></i>
    <div class="ml-4">
        <h4><?= htmlspecialchars($user['username']) ?></h4>
        <div class="profile-info">
            <p><b>Nama Lengkap:</b> <?= htmlspecialchars($user['nama']) ?></p>
            <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
            <p><b>No HP:</b> <?= htmlspecialchars($user['hp']) ?></p>
            <p><b>Alamat:</b><br><?= nl2br(htmlspecialchars($user['alamat'])) ?></p>
        </div>
    </div>
</div>


            <!-- Form Edit Kanan -->
            <div class="profile-right">
                <h3>Edit Profil</h3>
                <form action="edit_profil.php" method="post" class="space-y-4">

  <!-- Username + Nama Lengkap -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label for="username" class="block mb-1">Username</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>"
        class="w-full px-3 py-2 border rounded-md" required>
    </div>
    <div>
      <label for="nama" class="block mb-1">Nama Lengkap</label>
      <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($user['nama']); ?>"
        class="w-full px-3 py-2 border rounded-md" required>
    </div>
  </div>

  <!-- Email (disabled) + No HP -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label for="email" class="block mb-1">Email</label>
      <div class="input-lock">
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>"
          class="w-full px-3 py-2 border rounded-md editable-input" readonly>
        <i class="fas fa-lock lock-icon" id="emailLock"></i>
      </div>
      <p class="lock-msg" id="emailMsg">Email tidak dapat diubah.</p>
    </div>
    <div>
      <label for="hp" class="block mb-1">No HP</label>
      <div class="input-lock">
        <input type="text" id="hp" name="hp" value="<?= htmlspecialchars($user['hp']); ?>"
          class="w-full px-3 py-2 border rounded-md editable-input">
        <i class="fas fa-unlock-alt lock-icon" id="hpLock" style="display:none;"></i>
      </div>
      <p class="lock-msg" id="hpMsg" style="display:none;"></p>
    </div>
  </div>

  <!-- Alamat -->
  <div>
    <label for="alamat" class="block mb-1">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3"
      class="w-full px-3 py-2 border rounded-md"><?= htmlspecialchars($user['alamat']); ?></textarea>
  </div>

  <!-- Password Baru -->
  <div>
    <label for="password" class="block mb-1">Password Baru (Opsional)</label>
    <input type="password" id="password" name="password"
      class="w-full px-3 py-2 border rounded-md" placeholder="Kosongkan jika tidak ingin mengubah password">
  </div>

  <!-- Tombol Simpan -->
  <div class="flex justify-end">
    <button type="submit" class="px-6 py-2 rounded-md bg-black text-white">
      Simpan Perubahan
    </button>
  </div>
</form>
            </div>
    </div>

 <!-- Profile Drawer -->
<div id="profile-drawer" class="profile-drawer fixed top-0 right-0 w-full sm:w-96 h-full bg-[#1a1446] shadow-xl z-20 overflow-y-auto border-l-2 border-[#5e35b1] text-[#e2dbff]">
    <div class="p-4">
        <div class="flex justify-between items-center border-b border-[#5e35b1] pb-4">
            <h3 class="text-xl font-semibold text-[#ffe76d]">Profil Pengguna</h3>
            <button id="close-profile" class="text-[#e2dbff] hover:text-[#00e5ff]">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="py-4">
            <?php if (isset($_SESSION['username']) && $_SESSION['role'] != 'admin'): ?>
                <div class="text-center mb-6">
                    <i class="fas fa-user-circle text-6xl text-[#92fe9d] mb-4"></i>
                    <h4 class="text-2xl font-bold text-[#ffe76d]"><?= htmlspecialchars($_SESSION['username']); ?></h4>
                    <p class="text-md text-[#e0d3ff]"><b>Email :</b> <?= htmlspecialchars($_SESSION['email'] ?? 'Email tidak tersedia'); ?></p>
                </div>
                <ul class="space-y-3">
                    <li>
                        <a href="pesanan_saya.php" class="flex items-center p-3 rounded-lg bg-[#2c1e77] hover:bg-[#431b9a] transition duration-300">
                            <i class="fas fa-shopping-bag mr-3 text-[#00e5ff]"></i>
                            <span>Pesanan Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="login.php" class="flex items-center p-3 rounded-lg bg-[#2c1e77] hover:bg-[#431b9a] transition duration-300">
                            <i class="fas fa-cog mr-3 text-[#00e5ff]"></i>
                            <span>Ganti Akun</span>
                        </a>
                    </li>
                    <li>
                        <a href="edit_profil.php" class="flex items-center p-3 rounded-lg bg-[#2c1e77] hover:bg-[#431b9a] transition duration-300">
                            <i class="fas fa-user-edit mr-3 text-[#00e5ff]"></i>
                            <span>Edit Profile</span>
                        </a>
                    </li>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li>
                            <a href="admin_dashboard.php" class="flex items-center p-3 rounded-lg bg-[#2c1e77] hover:bg-[#431b9a] transition duration-300">
                                <i class="fas fa-tachometer-alt mr-3 text-[#00e5ff]"></i>
                                <span>Dashboard Admin</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <a href="logout.php" class="flex items-center p-3 rounded-lg logout-btn-profile">
                                <i class="fas fa-sign-out-alt mr-3 text-white"></i>
                                <span class="text-white">Logout</span>
                            </a>
                        </li>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-user-circle text-6xl text-[#5e35b1] mb-4"></i>
                        <p class="text-[#e2dbff] mb-6">Anda belum login.</p>
                        <a href="login.php" class="w-full bg-gradient-to-r from-[#00c9ff] to-[#92fe9d] text-[#0f0a24] py-2 px-6 rounded-lg hover:from-[#92fe9d] hover:to-[#00c9ff] hover:text-white transition duration-300 font-bold">
                            Login Sekarang
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Overlay -->
    <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-70 z-10"></div>

<!-- Footer -->
    <footer class="bg-[#1a1446] text-[#e2dbff] pt-12 pb-6 border-t-2 border-[#5e35b1]">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4 flex items-center text-[#ffe76d]">
                        <img src="img/logo.jpg" alt="Logo kecil ShopEase" class="h-6 mr-2 rounded-full border border-[#00e5ff]">
                       Médubleu
                    </h3>
                    <p class="text-[#e2dbff]">Selami gaya baru dengan koleksi pakaian & aksesoris bertema laut dari kami. Dirancang untuk kamu yang berani tampil beda, dengan memadukan seni, petualangan, dan kenyamanan maksimal.🌀</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-[#ffe76d]">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">Beranda</a></li>
                        <li><a href="produk.php" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">Produk</a></li>
                        <li><a href="index.php?#tentang" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">Tentang</a></li>
                        <li><a href="kontak.php" class="text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-[#ffe76d]">Kategori</h3>
                    <ul class="space-y-2">
                        <li><a href="produk.php#pakaian" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">Pakaian</a></li>
                        <li><a href="produk.php#aksesoris" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">Aksesoris</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-[#ffe76d]">Kontak Kami</h3>
                    <ul class="space-y-2 text-[#e2dbff]">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-[#00e5ff]"></i>
                            <span>Jl.Pangeran Cakrabuana,Cirebon</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-2 text-[#00e5ff]"></i>
                            <a href="https://wa.me/6287822183132" target="_blank" class="hover:underline">
                                +62 878-2218-3132
                            </a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-[#00e5ff]"></i>
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=medubleu.business@gmail.com" target="_blank" class="hover:underline">
                                medubleu.business@gmail.com
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-[#5e35b1] pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-[#e2dbff] mb-4 md:mb-0">&copy; 2025  Médubleu. All rights reserved.</p>
                <div class="flex space-x-4">
                    <a href="https://www.facebook.com/share/14F4U3CM7PG/?mibextid=qi2Omg" target="_blank" rel="noopener noreferrer" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.tiktok.com/@medu_bleu?_t=ZS-8yPFGhLrlEV&_r=1" target="_blank" rel="noopener noreferrer" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="https://www.instagram.com/medubleu?igsh=cmk0ZWFoa2ZjMm12" target="_blank" rel="noopener noreferrer" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/6287822183132" target="_blank" rel="noopener noreferrer" class="text-[#e2dbff] hover:text-[#00e5ff] transition duration-300">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

<script>
    document.getElementById('menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Profile functionality (kept as is)
    const profileBtn = document.getElementById('profile-btn');
    const closeProfile = document.getElementById('close-profile');
    const profileDrawer = document.getElementById('profile-drawer');
    const overlay = document.getElementById('overlay'); // Ensure overlay is defined

    profileBtn.addEventListener('click', () => {
        profileDrawer.classList.add('active');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    });

    closeProfile.addEventListener('click', () => {
        profileDrawer.classList.remove('active');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    });

    overlay.addEventListener('click', () => {
        profileDrawer.classList.remove('active');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    });

    // Initial cart count update (can be static or fetched from session if needed)
    // document.getElementById('cart-count').textContent = 0; // Hapus baris ini
</script>

</body>
</html>