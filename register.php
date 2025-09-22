<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <style>
    body {
      background-color: #0f0a24;
      font-family: 'Georgia', serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .register-container {
      background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
      width: 100%;
      max-width: 450px;
      padding: 30px 25px;
      border: 2px solid #5e35b1;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(153, 102, 255, 0.3);
      box-sizing: border-box;
    }

    h2 {
      text-align: center;
      color: #ffe76d;
      text-shadow: 0 0 5px #ffb347;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      color: #e0d3ff;
      margin-bottom: 5px;
      font-size: 0.9rem;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #00e5ff;
      border-radius: 5px;
      background-color: #150c34;
      color: #ffffff;
      font-family: 'Georgia', serif;
      font-size: 0.95rem;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical;
      min-height: 60px;
    }

        .register-button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(to right, #00c9ff, #92fe9d);
      color: #000000ff; /* Tetap putih */
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease; /* Ubah dari 'background' menjadi 'all' */
    }

    .register-button:hover {
      background: linear-gradient(to right, #92fe9d, #00c9ff); /* Ubah gradien saat hover */
      color: white; /* Pastikan tetap putih atau ubah jika ingin warna lain */
      transform: scale(1.05); /* Efek mengembang */
      box-shadow: 0 0 15px rgba(94, 53, 177, 0.7); /* Tambahkan shadow */
    }


    .link-login {
      text-align: center;
      margin-top: 15px;
    }

    a {
      color: #ffe96a;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    p {
      text-align: center;
      color: #e2dbff;
      font-size: 0.9rem;
    }

    /* Responsif */
    @media (max-width: 480px) {
      .register-container {
        margin: 20px;
        padding: 20px;
      }

      h2 {
        font-size: 1.3rem;
      }

      .register-button {
        font-size: 0.95rem;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Registrasi</h2>
    <form action="proses_register.php" method="post">
      <div class="form-group">
        <label>Nama:</label>
        <input type="text" name="nama" required>
      </div>
      <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Username:</label>
        <input type="text" name="username" required>
      </div>
      <div class="form-group">
        <label>Password:</label>
        <input type="password" name="password" required>
      </div>
      <div class="form-group">
        <label>No. HP:</label>
        <input type="text" name="hp">
      </div>
      <div class="form-group">
        <label>Alamat:</label>
        <textarea name="alamat"></textarea>
      </div>
      <input type="submit" name="daftar" value="Daftar" class="register-button">
    </form>
    <div class="link-login">
      <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
  </div>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'duplikat'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Username atau Email sudah terdaftar!',
            confirmButtonColor: '#5e35b1'
        });
    <?php elseif ($_GET['status'] == 'sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Registrasi Berhasil',
            text: 'Silakan login untuk melanjutkan.',
            confirmButtonColor: '#5e35b1'
        }).then(() => {
            window.location = 'login.php';
        });
    <?php elseif ($_GET['status'] == 'gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Registrasi Gagal',
            text: 'Silakan coba lagi.',
            confirmButtonColor: '#5e35b1'
        });
    <?php endif; ?>
<?php endif; ?>
</script>
</body>
</html>
