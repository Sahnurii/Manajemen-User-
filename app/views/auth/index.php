<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login - Manajemen User</title>

  <link href="<?= BASEURL; ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
  <link href="<?= BASEURL; ?>/css/sb-admin-2.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #224abe, #4e73df);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
      padding: 40px 35px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
    }

    .login-card img {
      width: 80px;
      margin-bottom: 10px;
    }

    .login-card h4 {
      color: #224abe;
      font-weight: 700;
      margin-bottom: 25px;
      font-size: 1.2rem;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      background-color: #224abe;
      border: none;
      border-radius: 10px;
    }

    .btn-primary:hover {
      background-color: #193a8a;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .footer {
      position: fixed;
      bottom: 10px;
      width: 100%;
      text-align: center;
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.9rem;
    }
  </style>
</head>

<body>

  <?php $flashData = Flasher::flash(); ?>
  <div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>

  <div class="login-card">
    <img src="<?= BASEURL; ?>/img/Logo.png" alt="Logo">
    <h4>Login Aplikasi Manajemen User</h4>

    <form action="<?= BASEURL; ?>/auth/process" method="POST">
      <div class="form-group text-left">
        <label for="email" class="small text-gray-700">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
      </div>
      <div class="form-group text-left">
        <label for="password" class="small text-gray-700">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password"
          required>
      </div>
      <button type="submit" class="btn btn-primary btn-block mt-3">Login</button>
    </form>

    <hr>
    <p class="small text-muted mb-0">© <?= date('Y'); ?> Kominfo</p>
  </div>

  <div class="footer">
    <span>Manajemen User</span>
  </div>

  <!-- JS -->
  <script src="<?= BASEURL; ?>/vendor/jquery/jquery.min.js"></script>
  <script src="<?= BASEURL; ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASEURL; ?>/vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="<?= BASEURL; ?>/js/sb-admin-2.min.js"></script>
  <script src="<?= BASEURL; ?>/js/dist/sweetalert2.all.min.js"></script>
  <script src="<?= BASEURL; ?>/js/script.js"></script>

</body>

</html>
