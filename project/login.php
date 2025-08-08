<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Akun</title>
  <link rel="icon" type="image/png" href="logo/logo.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font & Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #1e1e2f;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .container {
      background-color: #2b2b3d;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
      color: #fff;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 44px 12px 14px;
      margin-bottom: 18px;
      border-radius: 8px;
      border: none;
      background-color: #3a3a4f;
      color: #fff;
      font-size: 14px;
    }

    input[type="text"]::placeholder,
    input[type="password"]::placeholder {
      color: #aaa;
    }

    .password-field {
      position: relative;
    }

    .toggle {
      position: absolute;
      top: 50%;
      right: 14px;
      transform: translateY(-50%);
      color: #aaa;
      cursor: pointer;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #0065d1;
    }

    .link {
      text-align: center;
      font-size: 14px;
      color: #bbb;
      margin-top: 16px;
    }

    .link a {
      color: #62aaff;
      text-decoration: none;
    }

    .link a:hover {
      text-decoration: underline;
    }

    .alert {
      background-color: rgba(255, 0, 0, 0.1);
      color: #ff7c7c;
      padding: 10px;
      text-align: center;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .alert.success {
      background-color: rgba(0, 128, 0, 0.15);
      color: #7cffb6;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php elseif (isset($_GET['success'])): ?>
      <div class="alert success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>

      <div class="password-field">
        <input type="password" name="password" id="password" placeholder="Password" required>
        <i class="fas fa-eye toggle" id="eyeIcon" onclick="togglePassword()"></i>
      </div>

      <input type="submit" value="Login">
    </form>

    <div class="link">
      Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById("password");
      const icon = document.getElementById("eyeIcon");

      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>

</body>
</html>
