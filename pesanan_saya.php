<?php
session_start();
include "koneksi.php"; // Pastikan koneksi.php sudah di-include

// Atur zona waktu sesuai lokasi Anda
date_default_timezone_set('Asia/Jakarta'); // Contoh WIB


// Hitung jumlah jenis item di keranjang untuk user yang sedang login
$current_cart_count = 0;
if (isset($_SESSION['id_user']) && isset($_SESSION['cart'][$_SESSION['id_user']])) {
    // Cukup hitung berapa banyak item unik (kunci array) di keranjang
    $current_cart_count = count($_SESSION['cart'][$_SESSION['id_user']]);
}

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}
// Ambil data transaksi user
$id_user = $_SESSION['id_user'];
$query = $conn->prepare("SELECT * FROM tb_transaksi WHERE id_pelanggan = ? ORDER BY tanggal DESC");
$query->bind_param("i", $id_user);
$query->execute();
$result = $query->get_result();

// Ambil semua transaksi untuk user yang sedang login
// Menggunakan JOIN untuk mendapatkan nama produk yang terkait dengan transaksi
$query_transaksi = $conn->prepare("
    SELECT
        t.id_transaksi,
        t.tanggal,
        t.total_harga,
        GROUP_CONCAT(p.nama SEPARATOR ', ') AS nama_produk_list,
        COUNT(td.id_produk) AS jumlah_item_unik
    FROM
        tb_transaksi t
    JOIN
        tb_detail td ON t.id_transaksi = td.id_transaksi
    JOIN
        tb_produk p ON td.id_produk = p.id
    WHERE
        t.id_pelanggan = ?
    GROUP BY
        t.id_transaksi, t.tanggal, t.total_harga
    ORDER BY
        t.tanggal DESC
");

$query_transaksi->bind_param("i", $id_user);
$query_transaksi->execute();
$result_transaksi = $query_transaksi->get_result();

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Riwayat Pesanan Saya - Médubleu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
body {
    margin: 0;
    font-family: 'Georgia', serif;
    background-color: #0f0a24;
    color: #e2dbff;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

main {
    flex: 1; /* ini yang bikin footer selalu terdorong ke bawah */
    padding-top: 90px; /* jarak dari navbar */
}

nav {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
}

html, body {
    height: 100%;
    margin: 0;
}


    .container-custom {
    max-width: 1200px;
    margin: 100px auto 50px; /* kasih jarak dari navbar */
    padding: 2rem;
    background: #1e144d;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
}

.table-custom {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.03); /* biar lebih lembut */
    border-radius: 8px;
    overflow: hidden;
}

.table-custom th, .table-custom td {
    padding: 1rem;
    text-align: center;
    border-bottom: 1px solid #3a2f72;
    color: #e2dbff;
}

.table-custom th {
    background: linear-gradient(to right, #301eb5ff, #5e35b1);
    color: #ffe76d;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table-custom tbody tr:nth-child(even) {
    background: rgba(255,255,255,0.05); /* zebra striping */
}

.table-custom tbody tr:hover {
    background: rgba(94,53,177,0.3);
    transition: 0.3s;
}
        .btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(to right, #ffe76d, #ffc107);
    color: #0f0a24; /* teks hitam */
    padding: 10px 20px;
    border-radius: 9999px; /* biar rounded penuh */
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}
.btn-detail:hover {
    background: linear-gradient(to right, #ffc107, #ffe76d);
    transform: scale(1.03);

        }
        .no-orders-message {
            text-align: center;
            padding: 3rem 0;
            font-size: 1.2rem;
            color: #c7bfff;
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

    @media screen and (max-width: 768px) {
      .contact-container {
        flex-direction: column;
        padding: 120px 5% 50px;
      }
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
                      <a href="cart.php?from=kontak" class="relative p-2 text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300">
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

<main>
  <div class="container-custom w-[95%] sm:w-[90%] lg:w-[80%] mx-auto px-4 sm:px-6 md:px-8 mt-8">
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-8 text-center text-yellow-300 drop-shadow-lg">
      Riwayat Pesanan Saya
    </h1>

    <?php if ($result_transaksi->num_rows > 0): ?>
      <div class="overflow-x-auto rounded-lg border border-[#3a2f72]">
        <table class="table-custom w-full text-xs sm:text-sm md:text-base">
          <thead>
            <tr>
              <th>ID Transaksi</th>
              <th>Tanggal</th>
              <th>Produk</th>
              <th>Jumlah Item</th>
              <th>Total Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result_transaksi->fetch_assoc()): ?>
              <tr>
                <td>#<?= htmlspecialchars($row['id_transaksi']) ?></td>
                <td><?= date('d F Y, H:i', strtotime($row['tanggal'])) ?></td>
                <td><?= htmlspecialchars($row['nama_produk_list']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_item_unik']) ?></td>
                <td><?= rupiah($row['total_harga']) ?></td>
                <td>
                  <a href="cetak.php?id_transaksi=<?= htmlspecialchars($row['id_transaksi']) ?>&from=pesanan_saya"
                     class="btn-detail w-full sm:w-auto block sm:inline-block mt-2 sm:mt-0 text-center">
                    <i class="fas fa-eye"></i> Lihat Detail
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="no-orders-message">Anda belum memiliki riwayat pesanan.</p>
      <div class="text-center mt-4">
        <a href="produk.php" class="btn-detail">Mulai Belanja</a>
      </div>
    <?php endif; ?>
  </div>
</main>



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
                        <a href="#" class="flex items-center p-3 rounded-lg bg-[#2c1e77] hover:bg-[#431b9a] transition duration-300">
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