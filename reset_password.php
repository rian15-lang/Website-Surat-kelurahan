<?php
include '../../config/database.php';

$token = $_GET['token'] ?? '';

$q = mysqli_query($con,"SELECT * FROM pengguna
WHERE reset_token='$token'
AND reset_expired >= NOW()");

if(mysqli_num_rows($q)==0){
  die('Token tidak valid atau kadaluarsa');
}
?>

<!doctype html>
<html>
<head>
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">
<div class="card-body">

<h4 class="text-center mb-3">Reset Password</h4>

<form method="post" action="aksi/reset_password_proses.php">
<input type="hidden" name="token" value="<?= $token ?>">

<label>Password Baru</label>
<input type="password" name="password" class="form-control mb-3" required>

<button class="btn btn-success w-100">Simpan Password</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
