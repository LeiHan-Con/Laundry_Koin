<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Admin - Laundry Koin</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0; padding: 20px;
      min-height: 100vh; box-sizing: border-box;
      display: flex;
      justify-content: center;
      align-items: center;
      background:
        linear-gradient(rgba(15,35,75,0.45), rgba(15,35,75,0.45)),
        url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' width='220' height='300' viewBox='0 0 220 300'><rect x='5' y='5' width='210' height='290' rx='10' fill='%238b9bb4'/><rect x='5' y='5' width='210' height='55' rx='10' fill='%2364748f'/><circle cx='40' cy='32' r='10' fill='%23dbe4f0'/><rect x='130' y='22' width='60' height='20' rx='4' fill='%231e2f4f'/><circle cx='110' cy='170' r='80' fill='%23c3cede'/><circle cx='110' cy='170' r='60' fill='%2322344f'/><path d='M55 180q28-22 55 0t55 0a55 55 0 0 1-110 0' fill='%233d78a8'/></svg>") left bottom / auto 75vh repeat-x fixed,
        #13294b;
    }
    form {
      width: 100%; max-width: 360px; box-sizing: border-box;
      margin: 0; padding: 30px;
      background: white; border-radius: 16px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    }
    h1, p { text-align: center; color: #13294b; }
    input, button[type="submit"] {
      width: 100%; box-sizing: border-box;
      padding: 11px; margin: 6px 0 14px; border-radius: 8px;
    }
    input { border: 1px solid #a9bfd6; }
    input::-ms-reveal { display: none; }
    button[type="submit"] { border: 0; background: #1e90e8; color: white; cursor: pointer; }

    .password-wrapper {
      position: relative;
      margin: 6px 0 14px;
    }
    .password-wrapper input {
      margin: 0;
      padding-right: 42px;
    }
    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: 0;
      padding: 4px;
      display: flex;
      align-items: center;
      color: #64748f;
      cursor: pointer;
    }
    .toggle-password:hover { color: #13294b; }

    .login-link {
      margin: 2px 0 0;
      font-size: 14px;
      text-align: center;
      color: #64748f;
    }
    .login-link a {
      color: #1e90e8;
      text-decoration: none;
      font-weight: 600;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <form id="formRegister">
    <h1>Laundry Koin</h1>
    <p>Register admin</p>

    <label for="username">Username</label>
    <input type="text" id="username" required>

    <label for="password">Password</label>
    <div class="password-wrapper">
      <input type="password" id="password" required>
      <button type="button" class="toggle-password" data-target="password" aria-label="Lihat password">
        <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
          <circle cx="12" cy="12" r="3"/>
        </svg>
        <svg class="eye-off-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
          <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
          <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
          <line x1="1" y1="1" x2="23" y2="23"/>
        </svg>
      </button>
    </div>

    <label for="confirmPassword">Konfirmasi Password</label>
    <div class="password-wrapper">
      <input type="password" id="confirmPassword" required>
      <button type="button" class="toggle-password" data-target="confirmPassword" aria-label="Lihat password">
        <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
          <circle cx="12" cy="12" r="3"/>
        </svg>
        <svg class="eye-off-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
          <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
          <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
          <line x1="1" y1="1" x2="23" y2="23"/>
        </svg>
      </button>
    </div>

    <button type="submit">Daftar</button>

    <?php
      $loginUrl = url('/login');
    ?>
    <p class="login-link">
      Sudah punya akun? <a href="<?php echo $loginUrl; ?>">Login</a>
    </p>
  </form>

  <script>
    document.querySelectorAll(".toggle-password").forEach(function (btn) {
      btn.addEventListener("click", function () {
        const input = document.getElementById(this.dataset.target);
        const eyeIcon = this.querySelector(".eye-icon");
        const eyeOffIcon = this.querySelector(".eye-off-icon");
        const isPassword = input.type === "password";

        input.type = isPassword ? "text" : "password";
        eyeIcon.style.display = isPassword ? "none" : "block";
        eyeOffIcon.style.display = isPassword ? "block" : "none";
        this.setAttribute("aria-label", isPassword ? "Sembunyikan password" : "Lihat password");
      });
    });

    document.getElementById("formRegister").addEventListener("submit", function (e) {
      e.preventDefault();
      const pass = document.getElementById("password").value;
      const confirmPass = document.getElementById("confirmPassword").value;

      if (pass !== confirmPass) {
        alert("Password dan konfirmasi password tidak sama!");
        return;
      }

      alert("Akun berhasil didaftarkan!");
      window.location.href = "<?php echo url('/login'); ?>";
    });
  </script>
</body>
</html>