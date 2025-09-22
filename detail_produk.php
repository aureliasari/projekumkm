<?php
session_start();
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = intval($_GET['id']);
// Query ini sudah mengambil semua kolom dari tb_produk, termasuk 'stok'
$query = $conn->query("SELECT p.*, k.nama_kategori FROM tb_produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id = $id");
$produk = $query->fetch_assoc();

if (!$produk) {
    echo "<p class='text-center text-red-500 mt-10'>Produk tidak ditemukan!</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Produk</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
    body {
        background: linear-gradient(160deg, #110945ff, #24163dff);
        font-family: 'Georgia', serif;
        color: #e2dbff;
    }
    /* Judul Produk dengan Gradient Emas */
    .product-title {
        font-size: 2.5rem;
        font-weight: bold;
        background: linear-gradient(90deg, #ffe76d, #ffb347);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 15px rgba(255, 231, 109, 0.5);
    }

    /* Harga Glow */
    .product-price {
        color: #92fe9d;
        font-size: 1.4rem;
        font-weight: bold;
        text-shadow: 0 0 8px rgba(146, 254, 157, 0.6);
    }
    /* Badge Kategori */
    .category-badge {
    display: inline-block;
    background: rgba(0, 229, 255, 0.15);
    border: 1px solid #00e5ff;
    color: #00e5ff;
    font-weight: 1000;
    padding: 2px 8px;   /* lebih kecil biar pas sama teks */
    border-radius: 12px; /* radius disesuaikan */
    width: fit-content;  /* otomatis menyesuaikan panjang teks */
    max-width: max-content; /* biar gak melar */
}


    /* Deskripsi */
    .product-desc {
        color: #e0d3ff;
        line-height: 1.7;
        font-size: 1.05rem;
        white-space: normal;
        word-break: break-word;
        max-width: 100%;
    }
    /* Label ukuran */
    .size-label {
        font-weight: bold;
        color: #ffe76d;
        margin-bottom: 0.5rem;
        display: block;
    }

    /* Kontainer blur */
    .glass-effect {
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    #ukuran option {
        background-color: #1a1446;
        color: #ffffff;
    }
    /* === Overlay Latar Belakang Modal === */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9998;
    animation: fadeIn 0.3s ease-in-out;
}

/* === Modal Detail Produk === */
.modal-container {
   background: linear-gradient(160deg, #29199dff, #54309dff);
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
    padding: 3rem; /* Perhatikan padding ini */
    max-width: 900px;
    width: 95%;
    z-index: 100;
    position: relative; /* Sangat penting */
}


/* Hilangkan background transparan dan efek blur pada glass-effect */
.glass-effect {
    background: none !important;
    backdrop-filter: none !important;
    box-shadow: none !important;
    border: none !important;
}

/* Tombol Close (opsional, supaya lebih elegan) */
.btn-close {
    position: absolute;
    top: 1rem; /* Gunakan rem untuk konsistensi */
    right: 1rem; /* Gunakan rem untuk konsistensi */
    background: #ff4b5c;
    color: white;
    border: none;
    padding: 0.5rem 0.75rem; /* Sesuaikan padding */
    border-radius: 9999px; /* Membuat bulat sempurna */
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s ease;
    z-index: 9999; /* Pastikan di atas elemen lain */
    width: 2.5rem; /* Lebar tetap */
    height: 2.5rem; /* Tinggi tetap */
    display: flex; /* Untuk memusatkan ikon */
    align-items: center;
    justify-content: center;
    font-size: 1.2rem; /* Ukuran ikon */
}
.btn-close:hover {
    background: #e63b4e;
    transform: scale(1.05);
}


/* Hilangkan panah atas-bawah di input number (Chrome, Safari, Edge) */
input[type=number]::-webkit-outer-spin-button,
input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Hilangkan panah di Firefox */
input[type=number] {
    -moz-appearance: textfield;
}

</style>
</head>
<body class="text-white font-serif">

<div class="modal-overlay px-3">
  <div class="modal-container grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 items-center relative 
              w-[95%] sm:w-[90%] lg:w-[80%] max-w-4xl pt-12 pr-12"> <!-- Tambahkan kelas ini -->


        <!-- Tombol Close -->
    <button id="close-detail-modal-inside" class="btn-close">
      <i class="fas fa-times"></i>
    </button>

    <!-- Info Produk -->
    <div class="product-info-section space-y-3 md:space-y-4">

      <span class="category-badge block"><?= ucfirst($produk['nama_kategori']); ?></span>
      <h1 class="product-title text-2xl md:text-4xl"><?= $produk['nama']; ?></h1>

      <!-- Deskripsi -->
      <div class="product-desc-container">
        <p class="product-desc text-sm md:text-base">
          <?= nl2br($produk['deskripsi']); ?>
        </p>
      </div>

      <p class="product-desc text-sm md:text-base">
        Stok Tersedia : <span class="text-[#92fe9d]"><?= htmlspecialchars($produk['stok']); ?></span>
      </p>

      <!-- Form Tambah ke Keranjang -->
      <form action="add_to_cart.php" method="POST" id="add-to-cart-form">
        <input type="hidden" name="id_produk" value="<?= $produk['id']; ?>">
        <input type="hidden" name="hidden_nama" value="<?= $produk['nama']; ?>">
        <input type="hidden" name="hidden_harga" value="<?= $produk['harga']; ?>">
        <input type="hidden" name="hidden_foto" value="<?= $produk['foto']; ?>">
        <input type="hidden" name="add" value="1">

        <!-- Ukuran (khusus pakaian) -->
        <?php if (strtolower($produk['nama_kategori']) == "pakaian"): ?>
        <div class="mb-3">
          <label for="ukuran" class="block text-sm font-medium text-[#e0d3ff] mb-1">Pilih Ukuran:</label>
          <select id="ukuran" name="ukuran"
            class="w-full p-2 rounded-lg bg-[#1a1446] text-white border border-[#5e35b1] focus:outline-none focus:ring-2 focus:ring-[#00e5ff]">
            <option value="">Pilih ukuran</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
        </div>
        <?php endif; ?>

        <!-- Harga & Jumlah -->
        <div class="flex items-center flex-wrap gap-4 mb-4">
          <p class="product-price text-lg md:text-xl">Rp<?= number_format($produk['harga'], 0, ',', '.'); ?></p>

          <div class="flex items-center space-x-2">
            <button type="button" onclick="kurangiJumlah()"
              class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center border border-purple-400 rounded-md text-yellow-400 hover:bg-purple-600">
              -
            </button>

            <input type="number" name="jumlah" id="jumlah" value="1" min="1"
              class="w-16 sm:w-20 h-8 text-center text-white font-semibold rounded-md
                     bg-gradient-to-r from-[#1c0b40] to-[#0a021f] border border-purple-400"
              onblur="validasiJumlah(this)">

            <button type="button" onclick="tambahJumlah()"
              class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center border border-purple-400 rounded-md text-yellow-400 hover:bg-purple-600">
              +
            </button>
          </div>
        </div>

        <!-- Tombol Submit -->
        <button type="submit"
          class="w-full py-3 bg-gradient-to-r from-[#00c9ff] to-[#92fe9d] text-[#0f0a24] font-bold rounded-full 
                 hover:from-[#92fe9d] hover:to-[#00c9ff] hover:text-white transition duration-300 shadow-md">
          <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
        </button>
      </form>
    </div>

    <!-- Gambar Produk -->
    <div class="flex justify-center">
      <img src="img/<?= $produk['foto']; ?>" alt="<?= $produk['nama']; ?>"
        class="w-full max-w-sm md:max-w-md h-auto max-h-[250px] md:max-h-[400px] object-cover rounded-xl shadow-lg border border-[#ffe76d]/40">
    </div>
  </div>
</div>


<script>
  
function kurangiJumlah() {
    let input = document.getElementById("jumlah");
    let nilai = parseInt(input.value);
    if (nilai > 1) {
        input.value = nilai - 1;
    }
}

function tambahJumlah() {
    let input = document.getElementById("jumlah");
    let nilai = parseInt(input.value);
    input.value = nilai + 1;
}

function validasiJumlah(input) {
    let nilai = parseInt(input.value);
    if (isNaN(nilai) || nilai < 1) {
        input.value = 1;
    }
}





        // Script untuk menampilkan notifikasi di halaman induk setelah redirect
    document.addEventListener('DOMContentLoaded', function() {

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const cartCount = urlParams.get('cart_count'); // Ambil nilai cart_count

        if (status === 'success_add') {
            if (window.parent && window.parent.showNotification) {
                window.parent.showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
            }
            // PASTIKAN PEMANGGILAN INI ADA DAN BENAR
            if (window.parent && window.parent.updateCartCount && cartCount) {
                window.parent.updateCartCount(cartCount); // Panggil dengan nilai cartCount
            }
        } else if (status === 'error_size') {
            if (window.parent && window.parent.showNotification) {
                window.parent.showNotification('Mohon pilih ukuran terlebih dahulu!', 'error');
            }
        } else if (status === 'error_invalid_access') {
            if (window.parent && window.parent.showNotification) {
                window.parent.showNotification('Akses tidak sah.', 'error');
            }
        }

        // Hapus parameter URL agar notifikasi tidak muncul lagi saat refresh modal
        if (status) {
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?id=' + urlParams.get('id');
            window.history.replaceState({}, document.title, newUrl);
        }
    });

    const closeDetailModalInsideBtn = document.getElementById('close-detail-modal-inside');
        if (closeDetailModalInsideBtn) {
            closeDetailModalInsideBtn.addEventListener('click', function() {
                // Panggil fungsi closeProductDetailModal dari halaman induk
                if (window.parent && window.parent.closeProductDetailModal) {
                    window.parent.closeProductDetailModal();
                }
            });
        }
</script>

</body>
</html>