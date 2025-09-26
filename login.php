<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Co Kreatif</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .login-container {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .logo-circle {
      width: 80px;
      height: 80px;
      background-color: #ccc;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 14px;
      color: #333;
    }
  </style>
</head>
<body>

  <!-- Container Login -->
  <div class="login-container text-center">
    <!-- Logo Lingkaran -->
    <div class="logo-circle">
      Logo<br>Co. Kreatif
    </div>

    <!-- Judul -->
    <h4 class="mb-4">Selamat Datang di Co Kreatif</h4>

    <!-- Form Login -->
    <form id="loginForm">
      <div class="mb-3">
        <input type="text" id="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="password" id="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <!-- Area pesan error -->
    <div id="message" class="mt-3 text-danger"></div>
  </div>

  <!-- Script -->
  <script>
    // Menangani event submit form
    document.getElementById("loginForm").addEventListener("submit", function(event) {
      event.preventDefault(); // Mencegah form refresh halaman

      // Ambil nilai input
      const username = document.getElementById("username").value.trim();
      const password = document.getElementById("password").value.trim();

      // Dummy data login yang valid
      const validUsername = "userlsp";
      const validPassword = "smkisfibjm";

      // Validasi login
      if (username === validUsername && password === validPassword) {
        // Redirect ke halaman beranda jika login sukses
        window.location.href = "home.html";
      } else {
        // Tampilkan pesan error jika gagal login
        document.getElementById("message").textContent = "Username atau password salah!";
      }
    });
  </script>

</body>
</html>
