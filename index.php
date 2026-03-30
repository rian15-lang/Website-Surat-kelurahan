<?php
session_start();
include '../config/database.php';

if(isset($_POST['login'])){
  $u = trim($_POST['username']);
  $p = $_POST['password'];

  $stmt = mysqli_prepare($con,"
    SELECT 
    p.id,
    p.nama,
    p.username,
    p.id_desa,
    p.level,
    p.password,
    d.nama_desa
    FROM pengguna p
    LEFT JOIN desa d ON p.id_desa = d.id_desa
    WHERE p.username = ?
    LIMIT 1
    ");

  mysqli_stmt_bind_param($stmt,'s',$u);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $d = mysqli_fetch_assoc($res);

  if($d && password_verify($p, $d['password'])){
    $_SESSION['admin'] = [
      'id'        => $d['id'],
      'nama'      => $d['nama'],
      'username'  => $d['username'],
      'id_desa'   => $d['id_desa'],
      'nama_desa' => $d['nama_desa'], //  tambahan
      'level'     => $d['level'],
    ];

    header("Location: dashboard.php");
    exit;
  }else{
    $error = "Username atau password salah";
  }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin Desa</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    *{font-family:'Poppins',sans-serif}

    body{
      min-height:100vh;
      background:
      linear-gradient(rgba(0,0,0,.35),rgba(0,0,0,.35)),
      url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee');
      background-size:cover;
      background-position:center;
      display:flex;
      align-items:center;
      justify-content:center;
    }

    .login-card{
      width:380px;
      border-radius:18px;
      background:rgba(255,255,255,.95);
      animation:fadeUp .8s ease;
    }

    @keyframes fadeUp{
      from{opacity:0;transform:translateY(40px)}
      to{opacity:1;transform:translateY(0)}
    }

    .login-card h4{
      font-weight:600;
      color:#2f855a;
    }

    .form-control{
      border-radius:12px;
      padding:12px;
      transition:.3s;
    }

    .form-control:focus{
      border-color:#2f855a;
      box-shadow:0 0 0 .2rem rgba(47,133,90,.25);
    }

    .btn-desa{
      background:linear-gradient(135deg,#2f855a,#48bb78);
      border:none;
      border-radius:12px;
      padding:12px;
      font-weight:500;
      transition:.3s;
    }

    .btn-desa:hover{
      transform:translateY(-2px);
      box-shadow:0 8px 20px rgba(0,0,0,.25);
    }

    .logo-desa{
      width:70px;
      height:70px;
      border-radius:50%;
      background:#2f855a;
      color:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:30px;
      margin:-60px auto 10px;
      box-shadow:0 10px 25px rgba(0,0,0,.3);
    }
    .toggle-password{
      position:absolute;
      top:50%;
      right:15px;
      transform:translateY(-50%);
      cursor:pointer;
      color:#2f855a;
      font-size:1.2rem;
      transition:.3s;
    }

    .toggle-password:hover{
      color:#22543d;
      transform:translateY(-50%) scale(1.1);
    }
    .toggle-password.active{
      animation:pulse .3s;
    }
    @keyframes pulse{
      0%{transform:translateY(-50%) scale(1)}
      50%{transform:translateY(-50%) scale(1.2)}
      100%{transform:translateY(-50%) scale(1)}
    }

  </style>
</head>

<body>

  <div class="card login-card shadow-lg">
    <div class="card-body p-4">

      <div class="logo-desa">🌾</div>

      <h4 class="text-center mb-3">Login Admin Desa</h4>
      <p class="text-center text-muted mb-4" style="font-size:14px">
        Sistem Informasi Pemerintahan Desa
      </p>

      <?php if(!empty($error)): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
      <?php endif; ?>

      <form method="post">
        <input name="username" class="form-control mb-3" placeholder="Username" required>
        <div class="position-relative mb-4">
          <input type="password" name="password" id="password"
          class="form-control pe-5"
          placeholder="Password" required>

          <i class="bi bi-eye-fill toggle-password"
          onclick="togglePassword()"></i>
        </div>

        <button name="login" class="btn btn-desa w-100">Masuk</button>
      </form>
      <div class="text-center mt-3">
        <a href="lupa_password.php" class="text-primary fw-semibold">
          Lupa Password?
        </a>
      </div>

    </div>
  </div>
  <script>
    function togglePassword(){
      const input = document.getElementById('password');
      const icon  = document.querySelector('.toggle-password');

      if(input.type === "password"){
        input.type = "text";
        icon.classList.replace('bi-eye-fill','bi-eye-slash-fill');
      }else{
        input.type = "password";
        icon.classList.replace('bi-eye-slash-fill','bi-eye-fill');
      }
    }
  </script>

</body>
</html>
