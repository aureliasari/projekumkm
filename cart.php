<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header('location: login.php');
    exit();
}
$id_user = $_SESSION['id_user']; 

$from_page = $_GET['from'] ?? '';

$redirect_page = 'index.php'; 
if ($from_page !== '') {
    switch ($from_page) {
        case 'produk':
            $redirect_page = 'produk.php';
            break;
        case 'kontak':
            $redirect_page = 'kontak.php';
            break;
        case 'edit_profil':
            $redirect_page = 'edit_profil.php';
            break;
        default:
            $redirect_page = 'index.php';
            break;
    }
}

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi === 'hapus' && isset($_GET['id'])) {
        $id_produk = (string) $_GET['id'];

        if (isset($_SESSION['cart'][$id_user]) && array_key_exists($id_produk, $_SESSION['cart'][$id_user])) {
            unset($_SESSION['cart'][$id_user][$id_produk]);
        }

        header("Location: cart.php?status=item_removed&from=" . urlencode($from_page));
        exit();
    }

}

if (isset($_POST['update_quantity'])) {
    $id_produk = $_POST['item_id'];
    $new_qty = intval($_POST['new_quantity']);
    if ($new_qty > 0 && isset($_SESSION['cart'][$id_user][$id_produk])) {
        $_SESSION['cart'][$id_user][$id_produk]['jumlah'] = $new_qty;
    } elseif ($new_qty <= 0 && isset($_SESSION['cart'][$id_user][$id_produk])) {
        unset($_SESSION['cart'][$id_user][$id_produk]);
    }
    header("Location: cart.php?from=" . urlencode($from_page)); // Pertahankan parameter 'from'
    exit();
}

// Fungsi format rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

$cart = $_SESSION['cart'][$id_user] ?? [];
$total_belanja = 0; 
foreach ($cart as $item) {
    // Langsung tambahkan ke total_belanja di sini
    $total_belanja += $item['jumlah'] * $item['harga'];
}
// === CEK STOK PRODUK DI CART ===
// Jalankan cek stok hanya jika status bukan stok_kurang
if (!isset($_GET['status']) || $_GET['status'] !== 'stok_kurang') {
    foreach ($cart as $id_produk => $item) {
        $cekStok = $conn->prepare("SELECT stok FROM tb_produk WHERE id = ?");
        $cekStok->bind_param("i", $id_produk);
        $cekStok->execute();
        $result = $cekStok->get_result();
        $stokData = $result->fetch_assoc();
        $stokTersedia = $stokData['stok'] ?? 0;
        $cekStok->close();

        if ($item['jumlah'] > $stokTersedia) {
            header("Location: cart.php?status=stok_kurang&from=" . urlencode($from_page));
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Keranjang Belanja</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- FontAwesome untuk ikon silang -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(160deg, #110945, #24163d);
        color: #e2dbff;
        min-height: 100vh;
        padding: 2rem 1rem;
    }
    /* Style default untuk container kalau ADA PRODUK */
.container {
    max-width: 1250px;
    margin: auto;
    padding: 2rem;
    background: linear-gradient(160deg, #29199dff, #54309dff);
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.7);
    min-height: 700px; /* Tetap ada kalau keranjang TIDAK kosong */
    position: relative;
}

/* Style kalau KERANJANG KOSONG */
.container.cart-empty {
    min-height: auto; /* Ukuran menyesuaikan isi */
    padding: 2rem;
    text-align: center;
    display: flex; /* Supaya konten bisa di-center */
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

    .table-container {
        overflow-x: auto;
    }
    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table th, .table td {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid #5e35b1;
    }
    .table thead th {
        color: #ffe76d;
        text-shadow: 0 0 5px rgba(255, 231, 109, 0.4);
        font-size: 1.1rem;
    }
    .table tbody tr:last-child td, .table tbody tr:last-child th {
        border-bottom: none;
    }
    .table tbody tr:hover {
        background: rgba(94, 53, 177, 0.2);
    }
    .table img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #00e5ff;
        margin-right: 1rem;
    }
    .text-center { text-align: center; }
    .text-end { text-align: right; }
    .align-middle { vertical-align: middle; }
    .btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s;
    }
    .btn-danger {
        background: #ff4e00;
        color: white;
    }
    .btn-danger:hover { background: #ff9500; }
    .btn-outline-dark {
        background: none;
        border: 1px solid #c7bfff;
        color: #c7bfff;
    }
    .btn-outline-dark:hover {
        background: #c7bfff;
        color: #1a1446;
    }
    .empty-cart-message {
        text-align: center;
        font-size: 1.2rem;
        padding: 3rem 0;
        color: #c7bfff;
    }
    /* Style untuk tombol +/- */
    .qty-control {
    display: flex;
    align-items: center;
    justify-content: center;
}
    .qty-button {
        background-color: #431b9a;
        color: #ffe76d;
        border: 1px solid #5e35b1;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s, color 0.3s;
    }
    .qty-button:hover {
        background-color: #5e35b1;
    }
    .quantity-input {
    width: 120px; /* Lebar diperbesar dari 80px */
    padding: 0.5rem;
    border-radius: 6px;
    border: 1px solid #5e35b1;
     background: linear-gradient(160deg, #110945, #24163d);
    color: #e2dbff;
    text-align: center;
    -moz-appearance: textfield;
    margin: 0 0.5rem;
}
    .quantity-input::-webkit-outer-spin-button,
    .quantity-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    /* Gaya untuk tombol silang */
    .close-button {
        position: absolute;
        top: 1rem;
        right: 1rem;
        color: #e2dbff; /* Warna merah Tailwind CSS */
        font-size: 1.8rem;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .close-button:hover {
        color: #ff0000ff; /* Warna merah yang lebih gelap saat hover */
    }

    /* Custom styles for text and buttons */
    .text-yellow-300-custom {
        color: #ffe76d; /* Warna kuning yang sama dengan navbar dan judul lainnya */
        text-shadow: 0 0 5px rgba(255, 231, 109, 0.4); /* Efek glow */
    }

    .btn-hapus-custom {
    background: linear-gradient(to right, #ff4e00, #ff9500); /* oranye ke kuning */
    color: white; /* teks putih */
    font-weight: bold;
    padding: 8px 20px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.btn-hapus-custom:hover {
    opacity: 0.9;
    transform: scale(1.05); /* efek hover */
}


    .btn-beli-custom {
        background: linear-gradient(to right, #00c9ff, #92fe9d); /* Gradient biru-hijau */
        color: #0f0a24; /* Warna teks gelap */
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .btn-beli-custom:hover {
        background: linear-gradient(to right, #92fe9d, #00c9ff); /* Balik gradient saat hover */
        color: white; /* Warna teks putih saat hover */
        transform: scale(1.03);
    }

    .btn-belanja-sekarang-custom {
        background: linear-gradient(to right, #00c9ff, #92fe9d); /* Gradient biru-hijau */
        color: #0f0a24; /* Warna teks gelap */
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .btn-belanja-sekarang-custom:hover {
        background: linear-gradient(to right, #92fe9d, #00c9ff); /* Balik gradient saat hover */
        color: white; /* Warna teks putih saat hover */
        transform: scale(1.03);
    }
    .empty-cart {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 40px 0;
}
.quantity-input::-webkit-outer-spin-button,
.quantity-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.quantity-input {
    -moz-appearance: textfield;
}

</style>
</head>
<body>

<div class="container <?php echo empty($cart) ? 'cart-empty' : ''; ?>">
    <!-- Tombol Silang -->
    <a href="<?= htmlspecialchars($redirect_page) ?>" class="close-button">
        <i class="fas fa-times"></i>
    </a>

    <!-- Mengubah kelas text-yellow-300 menjadi text-yellow-300-custom -->
    <h1 class="text-4xl font-bold mb-8 text-center text-yellow-300-custom drop-shadow-lg">Keranjang Belanja</h1>

    <?php if (!empty($cart)) { ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr class="text-center align-middle">
                    <th scope="col" class="text-left">Produk</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Total Harga</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($cart as $id_produk => $item) {
                    $item_total = $item['jumlah'] * $item['harga'];
                ?>
                <tr>
                    <td class="align-middle">
                        <div class="flex items-center">
                            <img src="img/<?= htmlspecialchars($item["foto"]) ?>" alt="<?= htmlspecialchars($item["nama"]) ?>" class="inline-block align-middle">
                            <span class="inline-block align-middle font-medium text-lg ml-4"><?= htmlspecialchars($item["nama"]) ?></span>
                        </div>
                    </td>
                    <td class="text-center align-middle">
    <form method="POST" action="cart.php?from=<?= urlencode($from_page) ?>" class="qty-control">
        <input type="hidden" name="update_quantity" value="1">
        <input type="hidden" name="item_id" value="<?= htmlspecialchars($id_produk) ?>">
        <button type="button" class="qty-button" onclick="changeQty(this, -1)">-</button>
        <input type="number" name="new_quantity" value="<?= $item['jumlah'] ?>" min="1" required 
            class="quantity-input" onblur="validasiJumlah(this)" />
        <button type="button" class="qty-button" onclick="changeQty(this, 1)">+</button>
    </form>
</td>
<td class="text-center align-middle font-semibold"><?= rupiah($item["harga"]) ?></td>
<td class="text-center align-middle font-bold text-white"><?= rupiah($item_total) ?></td>
<td class="text-center align-middle">
    <a href="#" class="btn-hapus-custom delete-item-btn" 
       data-id="<?= htmlspecialchars($id_produk) ?>" 
       data-from="<?= urlencode($from_page) ?>">Hapus</a>
</td>

                <?php } ?>
                <tr>
                    <td colspan="3" class="text-end align-middle font-bold text-xl text-yellow-300-custom">Grand Total</td>
                    <th class="text-center align-middle font-bold text-xl text-green-300"><?= rupiah($total_belanja) ?></th>
                    <td class="text-center align-middle">
                        <!-- Mengubah kelas btn-outline-dark menjadi btn-beli-custom -->
                        <!-- Mengarahkan ke cetak.php -->
                        <a href="cetak.php?success=1&from=<?= urlencode($from_page) ?>" 
   type="button" class="btn btn-beli-custom" id="checkoutBtn">Beli</a>
 
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <?php } else { ?>
    <div class="empty-cart">
    <i class="fas fa-shopping-cart" style="font-size: 5rem; color: #888888; margin-bottom: 1rem;"></i>
    <p style="font-size: 1.2rem; color: #c7bfff; margin-bottom: 1rem;">
        Keranjang belanja kamu masih kosong.
    </p>
    <a href="produk.php" class="btn-belanja-sekarang-custom btn max-w-xs mx-auto">Belanja Sekarang</a>
</div>
<?php } ?>

<script>

    function validasiJumlah(input) {
    let nilai = parseInt(input.value);
    if (isNaN(nilai) || nilai < 1) {
        input.value = 1;
    }

    // Submit otomatis setelah selesai mengetik
    clearTimeout(input.dataset.timer);
    input.dataset.timer = setTimeout(() => {
        input.closest('form').submit();
    }, 400); // jeda 0.4 detik
}

function changeQty(button, delta) {
    const form = button.closest('form');
    const input = form.querySelector('input[name="new_quantity"]');
    let currentVal = parseInt(input.value);

    if (isNaN(currentVal)) {
        currentVal = 1;
    }

    let newVal = currentVal + delta;
    if (newVal < 1) {
        newVal = 1;
    }

    input.value = newVal;

    // Submit form hanya sekali
    form.submit();
}
  

// Tambahkan script ini untuk SweetAlert
// Tambahkan script ini untuk SweetAlert
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    if (status === 'item_removed') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil dihapus dari keranjang.',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + "?from=" + urlParams.get('from');
            window.history.replaceState({}, document.title, newUrl);
        });
    }

    if (status === 'empty_cart') {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang kosong',
            text: 'Tidak ada produk untuk dibeli.',
        }).then(() => {
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + (urlParams.get('from') ? ("?from=" + urlParams.get('from')) : "");
            window.history.replaceState({}, document.title, newUrl);
        });
    }

    if (status === 'tx_error') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memproses transaksi',
            text: 'Silakan coba lagi.',
        }).then(() => {
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + (urlParams.get('from') ? ("?from=" + urlParams.get('from')) : "");
            window.history.replaceState({}, document.title, newUrl);
        });
    }

    // ✅ Pindahkan pengecekan stok_kurang ke sini
    if (status === 'stok_kurang') {
        Swal.fire({
            icon: 'warning',
            title: 'Stok Tidak Cukup!',
            text: 'Jumlah pembelian melebihi stok yang tersedia.',
        }).then(() => {
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + (urlParams.get('from') ? ("?from=" + urlParams.get('from')) : "");
            window.history.replaceState({}, document.title, newUrl);
        });
    }

    // Konfirmasi sebelum checkout saat klik tombol "Beli"
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href');
            Swal.fire({
                title: 'Lanjutkan checkout?',
                text: 'Transaksi akan diproses.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjut',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = target;
                }
            });
        });
    }

    // SweetAlert konfirmasi hapus item
    document.querySelectorAll('.delete-item-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const itemId = this.dataset.id;
            const fromPage = this.dataset.from;

            Swal.fire({
                title: 'Yakin ingin menghapus produk ini?',
                text: "Produk akan dihapus dari keranjang Anda.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `cart.php?aksi=hapus&id=${itemId}&from=${fromPage}`;
                }
            });
        });
    });
});
</script>

</body>
</html>