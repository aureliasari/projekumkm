<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <title>Login</title>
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

    .login-container {
      background: linear-gradient(135deg, #1a1446, #2c1e77, #431b9a);
      width: 100%;
      max-width: 400px;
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

    .close-button:hover {
      color: #ff4e00;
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
      color: #d8cfff;
      margin-bottom: 5px;
      font-size: 0.9rem;
    }

    input[type="text"],
    input[type="password"],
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

        .login-button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(to right, #00c2ff, #22d9a4);
      color: #000000ff; /* Tetap putih */
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease; /* Ubah dari 'background' menjadi 'all' */
    }

    .login-button:hover {
      background: linear-gradient(to right, #5effd7, #00f0ff); /* Ubah gradien saat hover */
      color: white; /* Pastikan tetap putih atau ubah jika ingin warna lain */
      transform: scale(1.05); /* Efek mengembang */
      box-shadow: 0 0 15px rgba(94, 53, 177, 0.7); /* Tambahkan shadow */
    }


    .error {
      color: #ffed8a;
      background-color: #372050;
      border: 1px solid #ffae42;
      padding: 10px;
      margin-top: 10px;
      border-radius: 5px;
      font-size: 0.9rem;
    }

    a {
      color: #7fe3f3;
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
      .login-container {
        margin: 20px;
        padding: 20px;
      }

      h2 {
        font-size: 1.3rem;
      }

      .login-button {
        font-size: 0.95rem;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
<div class="login-container">
  <!-- Tombol Silang -->
  <a href="index.php" class="close-button">
    <i class="fas fa-times"></i>
  </a>
  <h2>Login Form</h2>
  <form action="proses_login.php" method="post">
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
    </div>
    <input type="submit" value="Login" class="login-button">
    <?php
    if (isset($_GET['error'])) {
        echo '<p class="error">' . $_GET['error'] . '</p>';
    }
    ?>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar</a></p>
  <p><a href="forgot_password.php">Lupa Password?</a></p>
</div>
</body>
</html>