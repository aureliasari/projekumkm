<?php
session_start();
include "koneksi.php";
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    // Cek apakah email terdaftar
    $stmt = $conn->prepare("SELECT id, username FROM data2 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Cek apakah sudah ada permintaan reset yang belum diproses
        $check = $conn->prepare("SELECT id FROM tb_permintaan_reset WHERE user_id = ? AND status = 'pending'");
        $check->bind_param("i", $user['id']);
        $check->execute();
        $res_check = $check->get_result();

        if ($res_check->num_rows > 0) {
            $message = "Anda sudah mengirim permintaan reset password. Mohon tunggu proses admin.";
            $message_type = 'info';
        } else {
            // Simpan permintaan reset password ke tabel tb_permintaan_reset
            $insert = $conn->prepare("INSERT INTO tb_permintaan_reset (user_id, username, email) VALUES (?, ?, ?)");
            $insert->bind_param("iss", $user['id'], $user['username'], $email);
            if ($insert->execute()) {
                $message = "Permintaan reset password berhasil dikirim. Mohon tunggu konfirmasi dari admin.";
                $message_type = 'success';
            } else {
                $message = "Gagal mengirim permintaan reset password. Silakan coba lagi.";
                $message_type = 'error';
            }
            $insert->close();
        }
        $check->close();
    } else {
        $message = "Email tidak terdaftar.";
        $message_type = 'error';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <title>Lupa Password</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background-color: #1b0b2e;
      font-family: 'Georgia', serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
      width: 100%;
      max-width: 380px;
      padding: 30px 25px;
      border: 2px solid #5e35b1;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(153, 102, 255, 0.3);
      position: relative;
      box-sizing: border-box;
    }

    .close-button {
      position: absolute;
      top: 15px;
      right: 15px;
      color: #e0d3ff;
      font-size: 1.5rem;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .close-button:hover { color: #ff4e00; }

    h2 {
      text-align: center;
      color: #ffe76d;
      text-shadow: 0 0 5px #ffb347;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }

    .form-group { margin-bottom: 15px; }

    label {
      display: block;
      color: #d8cfff;
      margin-bottom: 5px;
      font-size: 0.9rem;
    }

    input[type="email"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #6ad7ff;
      border-radius: 5px;
      background-color: #160e33;
      color: #f0f8ff;
      font-family: 'Georgia', serif;
      font-size: 0.95rem;
      box-sizing: border-box;
    }

    .submit-button {
       width: 100%;
  padding: 12px;
  background: linear-gradient(to right, #00c2ff, #22d9a4); /* Sesuaikan dengan warna tombol lain */
  color: #000000ff; /* Warna teks default putih */
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  font-size: 1rem;
  transition: all 0.3s ease; /* Animasi halus untuk semua properti */
}
    .submit-button:hover {
       background: linear-gradient(to right, #5effd7, #00f0ff); /* Warna gradien saat hover */
  color: white; /* Warna teks saat hover */
  transform: scale(1.05); /* Efek mengembang */
  box-shadow: 0 0 15px rgba(94, 53, 177, 0.7); /* Efek glow */
}

    p {
      text-align: center;
      color: #e2dbff;
      margin-top: 15px;
      font-size: 0.9rem;
    }

    a { color: #7fe3f3; text-decoration: none; }
    a:hover { text-decoration: underline; }

    /* Responsif */
    @media (max-width: 480px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
      h2 { font-size: 1.3rem; }
      .submit-button { font-size: 0.95rem; padding: 10px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="login.php" class="close-button">
      <i class="fas fa-times"></i>
    </a>
    <h2>Lupa Password</h2>
    <form action="forgot_password.php" method="post">
      <div class="form-group">
        <label for="email">Masukkan Email Anda:</label>
        <input type="email" id="email" name="email" required>
      </div>
      <input type="submit" value="Kirim Permintaan Reset" class="submit-button">
    </form>
    <p>Kembali ke <a href="login.php">Login</a></p>
  </div>

  <?php if (!empty($message)): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let iconType = '<?= $message_type; ?>';
      let titleText = '';
      if (iconType === 'success') titleText = 'Berhasil!';
      else if (iconType === 'error') titleText = 'Gagal!';
      else if (iconType === 'info') titleText = 'Informasi!';
      else if (iconType === 'warning') titleText = 'Perhatian!';

      Swal.fire({
        icon: iconType,
        title: titleText,
        text: '<?= $message; ?>',
        confirmButtonColor: '#5e35b1'
      }).then(() => {
        if (iconType === 'success') {
          window.location.href = 'login.php';
        }
      });
    });
  </script>
  <?php endif; ?>
</body>
</html>
