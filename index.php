<?php
session_start();
include "koneksi.php";

$produk_terbaru = mysqli_query($conn, "SELECT * FROM tb_produk ORDER BY id DESC LIMIT 4");

// Hitung jumlah jenis item di keranjang untuk user yang sedang login
$current_cart_count = 0;
if (isset($_SESSION['id_user']) && isset($_SESSION['cart'][$_SESSION['id_user']])) {
    // Cukup hitung berapa banyak item unik (kunci array) di keranjang
    $current_cart_count = count($_SESSION['cart'][$_SESSION['id_user']]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médubleu - Belanja Online Mudah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Georgia&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
     <!-- Tambahkan SweetAlert2 CDN di sini -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #0f0a24;
            color: #e2dbff;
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

        .swiper-container {
            width: 100%;
            padding-top: 60%;
            position: relative;
            margin-top: 64px;
            overflow: hidden;
        }

        .swiper-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
            height: 100%;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .swiper-slide-content {
            position: absolute;
            padding: 15px 25px;
            border-radius: 8px;
            text-align: left;
            max-width: 60%;
        }

        .swiper-slide-content h3 {
            font-size: 3.0rem;
            font-weight: bold;
            margin-bottom: 8px;
            color: #ffe76d;
            text-shadow: 0 0 3px #000000, 0 0 5px #000000;
        }

        .swiper-slide-content p {
    font-size: 1.2rem; /* lebih besar biar jelas */
    color: #ffffff; /* putih */
    font-weight: 600; /* sedikit tebal */
    line-height: 1.6;
    text-shadow: 0 0 5px #000000, 0 0 8px rgba(0,0,0,0.7); /* biar tetap terbaca di background terang */
}

        .swiper-slide-content-bottom-left {
            bottom: 0%;
            left: 0%;
            transform: none;
        }

        .swiper-slide-content-bottom-center {
            bottom: 3%;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }

        .swiper-slide-content-bottom-right {
            bottom: 0%;
            right: 0%;
            transform: none;
            text-align: right;
        }

        .swiper-button-next, .swiper-button-prev {
            color: #ffe76d !important;
        }

        .swiper-pagination-bullet-active {
            background: #ffe76d !important;
        }

        @media (min-width: 768px) {
            .swiper-container {
                padding-top: 45%;
                margin-top: 64px;
            }
        }

        @media (min-width: 1024px) {
            .swiper-container {
                padding-top: 42%;
                margin-top: 64px;
            }
        }

        .product-detail-modal {
            max-width: 1000px;
            width: 95vw;
            max-height: 98vh;
            height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        @media (max-width: 1024px) {
            .product-detail-modal {
                max-width: 98vw;
                width: 98vw;
                height: 90vh;
            }
        }
        @media (max-width: 768px) {
            .product-detail-modal {
                max-width: 100vw;
                width: 100vw;
                max-height: 100vh;
                height: 95vh;
                border-radius: 0;
            }
        }

        .product-detail-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .product-detail-modal-content-wrapper {
            position: relative;
            background: linear-gradient(160deg, #110945ff, #24163dff);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            color: #e2dbff;
        }

        .product-detail-modal-close-btn {
            display: none; /* This button is now inside the loaded content */
        }

        #notif {
            position: fixed;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(160deg, #4CD4A8, #2DD5F9);
            color: black;
            padding: 14px 24px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 9999;
            opacity: 0;
            transition: all 0.5s ease;
        }

        #overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 10;
            display: none;
        }
        #overlay:not(.hidden) {
            display: block;
        }
    </style>
</head>
<body>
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
                    <a href="index.php" class="text-[#ffe76d] hover:text-[#00e5ff] transition duration-300 font-medium">Beranda</a>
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
    <a href="cart.php?from=index" class="relative p-2 text-[#e0d3ff] hover:text-[#00e5ff] transition duration-300">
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
            <li><a href="index.php" class="block text-[#ffe76d] hover:text-[#00e5ff] transition duration-300 font-medium text-lg py-2">Beranda</a></li>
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

    <!-- Swiper Carousel -->
    <div class="swiper-container mt-0">
        <div class="swiper-wrapper">
            <!-- Slide 1: Koleksi Terbaru (Kiri Bawah) -->
            <div class="swiper-slide" style="background-image: url('img/baju2.jpg');">
                <div class="swiper-slide-content swiper-slide-content-bottom-left">
                    <h3>Koleksi Terbaru</h3>
                    <p>Temukan gaya terbaru yang stylish dan nyaman untuk setiap kesempatan.</p>
                    <a href="produk.php" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-[#00c9ff] to-[#92fe9d] text-[#0f0a24] font-bold rounded-full hover:from-[#92fe9d] hover:to-[#00c9ff] hover:text-white transition duration-300 shadow-lg">
                        Belanja Sekarang
                    </a>
                </div>
            </div>
            <!-- Slide 2: Aksesoris Unik (Tengah Bawah) -->
            <div class="swiper-slide" style="background-image: url('img/topi1.jpg');">
                <div class="swiper-slide-content swiper-slide-content-bottom-center">
                    <h3>Aksesoris Unik</h3>
                    <p>Lengkapi penampilanmu dengan sentuhan aksesoris pilihan yang akan membuatmu bersinar.</p>
                    <a href="produk.php" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-[#00c9ff] to-[#92fe9d] text-[#0f0a24] font-bold rounded-full hover:from-[#92fe9d] hover:to-[#00c9ff] hover:text-white transition duration-300 shadow-lg">
                        Belanja Sekarang
                    </a>
                </div>
            </div>
            <!-- Slide 3: Diskon Spesial (Kanan Bawah) -->
            <div class="swiper-slide" style="background-image: url('img/jepitan2.jpg');">
                <div class="swiper-slide-content swiper-slide-content-bottom-right">
                    <h3>Diskon Spesial</h3>
                    <p>Jangan lewatkan penawaran menarik dan diskon besar untuk produk favoritmu sekarang juga!</p>
                    <a href="produk.php" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-[#00c9ff] to-[#92fe9d] text-[#0f0a24] font-bold rounded-full hover:from-[#92fe9d] hover:to-[#00c9ff] hover:text-white transition duration-300 shadow-lg">
                        Belanja Sekarang
                    </a>
                </div>
            </div>
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>
        <!-- Add Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>


    <!-- Category Section -->
<section id="kategori" class="py-12 bg-[#1a1446]">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-[#ffe76d]">Kategori Populer</h2>

        <!-- Lebar lebih besar -->
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 gap-4">
                <a href="produk.php#pakaian" class="bg-[#2c1e77] rounded-lg p-4 text-center hover:shadow-xl transition duration-300 cursor-pointer border border-[#5e35b1]">
                    <div class="bg-[#431b9a] rounded-full p-3 w-16 h-16 mx-auto flex items-center justify-center mb-2 shadow-md">
                        <i class="fas fa-tshirt text-[#92fe9d] text-2xl"></i>
                    </div>
                    <span class="font-medium text-[#e0d3ff]">Pakaian</span>
                </a>
                <a href="produk.php#aksesoris" class="bg-[#2c1e77] rounded-lg p-4 text-center hover:shadow-xl transition duration-300 cursor-pointer border border-[#5e35b1]">
                    <div class="bg-[#431b9a] rounded-full p-3 w-16 h-16 mx-auto flex items-center justify-center mb-2 shadow-md">
                        <i class="fas fa-gem text-[#92fe9d] text-2xl"></i>
                    </div>
                    <span class="font-medium text-[#e0d3ff]">Aksesoris</span>
                </a>
            </div>
        </div>

    </div>
</section>

    <!-- produk terbaru -->
<section class="py-12 bg-[#0f0a24]">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#ffe76d]">Produk Terbaru</h2>
            <a href="produk.php" class="text-[#00e5ff] hover:underline font-medium">Lihat Semua</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php while ($row = mysqli_fetch_assoc($produk_terbaru)) { ?>
                <div class="bg-[#1a1446] rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300 border border-[#5e35b1]">
                    <div class="relative overflow-hidden h-48">
                        <img src="img/<?php echo $row['foto']; ?>"
                             alt="<?php echo $row['nama']; ?>"
                             class="w-full h-full object-cover">
                        <!-- Hapus product-overlay dan tombol hati/mata yang terpisah di sini -->
                        <div class="absolute top-2 right-2">
                            <span class="bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <!-- Tambahkan text-center di sini untuk memusatkan konten -->
                        <h3 class="text-lg font-semibold mb-1 text-[#ffe76d] text-center"><?php echo $row['nama']; ?></h3>
                        <p class="text-lg font-bold text-[#92fe9d] text-center mb-2">
                            Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?>
                        </p>

                        <!-- Tombol Lihat Detail yang disamakan dengan produk.php -->
                        <a href="detail_produk.php?id=<?php echo $row['id']; ?>"
                           class="view-detail-btn block w-full py-2 text-center bg-gradient-to-r from-[#ffe76d] to-[#ffcc00] text-[#0f0a24] font-bold rounded-full hover:from-[#ffcc00] hover:to-[#ffe76d] hover:text-[#0f0a24] transition duration-300 shadow-md"
                           data-product-id="<?php echo $row['id']; ?>">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

    <!-- Storytelling Produk Section -->
    <section id="tentang" class="py-12 bg-[#1a1446]">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-[#ffe76d]">Kisah di Balik Produk Kami</h2>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="md:w-1/2">
                    <img src="img/tentang.jpg" alt="Ilustrasi proses pembuatan produk dengan tangan" class="rounded-full shadow-xl border-2 border-[#5e35b1]">
                </div>
                <div class="md:w-1/2 text-center md:text-left">
                    <p class="text-lg mb-4 text-[#e2dbff]">MéduBleu lahir dari mimpi sederhana dua siswa SMK – seorang siswi pecinta seni dan seorang siswa yang hobi menjelajah alam.
Mereka ingin menciptakan sesuatu yang lebih dari sekadar pakaian: karya yang bisa dipakai, dinikmati, dan menginspirasi.</p>
                    <p class="text-lg mb-4 text-[#e2dbff]">Terinspirasi oleh keindahan bawah laut – dari megahnya paus, anggunnya ubur-ubur, hingga misteri ombak dan kehidupan laut lainnya – mereka merancang kaos yang bukan hanya nyaman, tapi juga punya jiwa.
Setiap detail dibuat dengan hati, dari pemilihan bahan cotton combed 24s yang adem dan ringan, hingga desain ilustrasi eksklusif yang nggak akan kamu temukan di pasaran.</p>
                    <p class="text-lg text-[#e2dbff]">Bagi mereka, MéduBleu adalah simbol keberanian anak muda untuk berani bermimpi, berkarya, dan memulai usaha sendiri.
Dengan membeli produk ini, kamu bukan hanya mendapatkan kaos berkualitas – tapi juga ikut mendukung perjalanan dua pelajar yang sedang mengubah mimpi jadi nyata. 🌊✨.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Model Photos Section -->
    <section class="py-12 bg-[#0f0a24]">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-[#ffe76d]">Inspirasi Gaya Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#1a1446] rounded-lg overflow-hidden shadow-md border border-[#5e35b1]">
                    <img src="img/model1.jpg" alt="Model mengenakan pakaian gaya urban chic" class="w-full aspect-[4/5] object-cover rounded-t-lg">
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-semibold text-[#ffe76d]">Nyaman untuk Semua</h3><br>
                        <p class="text-[#e2dbff]">Potongan regular fit unisex, pas dipakai pria maupun wanita, cocok buat sehari-hari.</p>
                    </div>
                </div>
                <div class="bg-[#1a1446] rounded-lg overflow-hidden shadow-md border border-[#5e35b1]">
                    <img src="img/model3.jpg" alt="Model mengenakan pakaian gaya urban chic" class="w-full aspect-[4/5] object-cover rounded-t-lg">
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-semibold text-[#ffe76d]">Memadukan Keindahan Laut</h3><br>
                        <p class="text-[#e2dbff]">Desain eksklusif dari keindahan samudra: ombak, paus, ubur-ubur, dan kehidupan bawah laut.</p>
                    </div>
                </div>
                <div class="bg-[#1a1446] rounded-lg overflow-hidden shadow-md border border-[#5e35b1]">
                    <img src="img/model2.jpg" alt="Model mengenakan pakaian gaya urban chic" class="w-full aspect-[4/5] object-cover rounded-t-lg">
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-semibold text-[#ffe76d]">Santai & Stylish</h3><br>
                        <p class="text-[#e2dbff]">Mudah dipadukan dengan jeans, short pants, atau outer — tetap keren tanpa ribet.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 bg-[#1a1446]">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="flex flex-col items-center text-center p-6 bg-[#2c1e77] rounded-lg shadow-md border border-[#5e35b1]">
                    <div class="bg-[#431b9a] rounded-full p-4 mb-4 shadow-md">
                        <i class="fas fa-truck text-[#92fe9d] text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-[#ffe76d]">Gratis Ongkir</h3>
                    <p class="text-[#e2dbff]">Gratis ongkos kirim untuk pesanan pertama dan minimal pembelian Rp100.000</p>
                </div>
                <div class="flex flex-col items-center text-center p-6 bg-[#2c1e77] rounded-lg shadow-md border border-[#5e35b1]">
                    <div class="bg-[#431b9a] rounded-full p-4 mb-4 shadow-md">
                        <i class="fas fa-shield-alt text-[#92fe9d] text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-[#ffe76d]">Keunggulan Produk</h3>
                    <p class="text-[#e2dbff]">Semua produk kami memiliki desain yang eksklusif</p>
                </div>
                <div class="flex flex-col items-center text-center p-6 bg-[#2c1e77] rounded-lg shadow-md border border-[#5e35b1]">
                    <div class="bg-[#431b9a] rounded-full p-4 mb-4 shadow-md">
                        <i class="fas fa-headset text-[#92fe9d] text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-[#ffe76d]">Bantuan 24/7</h3>
                    <p class="text-[#e2dbff]">Customer service kami siap membantu Anda kapan saja</p>
                </div>
            </div>
        </div>
    </section>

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
    <!-- Product Detail Modal -->
    <div id="product-detail-modal" class="product-detail-modal">
        <iframe id="product-detail-iframe" src="" frameborder="0" class="w-full h-full rounded-2xl"></iframe>
    </div>

   <!-- ... kode HTML lainnya ... -->

   <!-- Notifikasi -->
<div id="notif" style="
    position: fixed;
    top: -60px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(160deg, #4CD4A8, #2DD5F9);
    color: black;
    padding: 14px 24px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    z-index: 9999;
    opacity: 0;
    transition: all 0.5s ease;
">
</div>


    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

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
            // If you have other modals/drawers, close them here too
            // cartDrawer.classList.remove('active'); // Removed cart drawer
            closeProductDetailModal(); // Close product detail modal if open
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        });

        // Product Detail Modal (kept as is, but simplified handleAddToCartDetail)
        const productDetailModal = document.getElementById('product-detail-modal');
        const productDetailContent = document.getElementById('product-detail-content');
        const notif = document.getElementById('notif'); // Ensure notif is defined

               function openProductDetailModal(productId) {
            const productDetailIframe = document.getElementById('product-detail-iframe');
            productDetailIframe.src = `detail_produk.php?id=${productId}`; // Set iframe src
            productDetailModal.classList.add('active');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Optional: Add a loading state for the iframe
            productDetailIframe.onload = function() {
                // You can remove a loading spinner here if you added one
            };
        }


        // Di dalam <script> di index.php dan produk.php
function closeProductDetailModal() {
    productDetailModal.classList.remove('active');
    overlay.classList.add('hidden');
    document.body.style.overflow = '';
}
// Pastikan fungsi ini didefinisikan di scope global atau sebagai window.closeProductDetailModal
window.closeProductDetailModal = closeProductDetailModal; // Tambahkan baris ini jika belum ada

        document.querySelectorAll('.view-detail-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                openProductDetailModal(productId);
            });
        });

        // Fungsi untuk menampilkan notifikasi (sudah ada)
window.showNotification = function(message, type) {
    const notifElement = document.getElementById('notif');
    notifElement.textContent = message;

    // Reset background color
    notifElement.style.background = '';
    notifElement.style.color = 'black'; // Default text color

    if (type === 'success') {
        notifElement.style.background = 'linear-gradient(160deg, #4CD4A8, #2DD5F9)'; // Greenish-blue
        notifElement.style.color = 'black';
    } else if (type === 'error') {
        notifElement.style.background = 'linear-gradient(160deg, #FF4E00, #FF9500)'; // Red-orange
        notifElement.style.color = 'black';
    }

    notifElement.style.top = '20px'; // Muncul dari atas
    notifElement.style.opacity = '1';

    setTimeout(() => {
        notifElement.style.top = '-60px'; // Kembali ke atas
        notifElement.style.opacity = '0';
    }, 3000); // Notifikasi akan hilang setelah 3 detik
};

// Fungsi untuk memperbarui jumlah keranjang di navbar
window.updateCartCount = function(count) {
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
};

        // Initial cart count is already set by PHP: <?= $current_cart_count; ?>
        // No need for an AJAX call here since it's set on page load.

       
    </script>

</body>
</html>