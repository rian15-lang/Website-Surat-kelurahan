<?php
include '../../config/database.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/PHPMailer/src/Exception.php';
require '../../vendor/PHPMailer/src/PHPMailer.php';
require '../../vendor/PHPMailer/src/SMTP.php';

$email = $_POST['email'];

$q = mysqli_query($con,"SELECT * FROM pengguna WHERE email='$email' AND status='aktif'");
if(mysqli_num_rows($q)==0){
  die('Email tidak terdaftar');
}

$user = mysqli_fetch_assoc($q);

// buat token
$token = bin2hex(random_bytes(32));
$expired = date('Y-m-d H:i:s', strtotime('+1 hour'));

mysqli_query($con,"UPDATE pengguna SET
reset_token='$token',
reset_expired='$expired'
WHERE id='{$user['id']}'");

// link reset
$link = "http://localhost/kotarikitgaib/reset_password.php?token=$token";

$mail = new PHPMailer(true);

try {
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = 'email@gmail.com'; // ganti
  $mail->Password   = 'APP_PASSWORD';    // app password gmail
  $mail->SMTPSecure = 'tls';
  $mail->Port       = 587;

  $mail->setFrom('email@gmail.com', 'Sistem Desa');
  $mail->addAddress($email);

  $mail->isHTML(true);
  $mail->Subject = 'Reset Password';
  $mail->Body = "
  <h3>Reset Password</h3>
  <p>Halo <b>{$user['nama']}</b>,</p>
  <p>Klik tombol di bawah untuk reset password:</p>
  <p>
    <a href='$link' style='padding:10px 15px;background:#0d6efd;color:white;text-decoration:none;border-radius:5px'>
      Reset Password
    </a>
  </p>
  <small>Link berlaku 1 jam</small>
  ";

  $mail->send();
  echo "Link reset berhasil dikirim ke email";

} catch (Exception $e) {
  echo "Gagal kirim email: {$mail->ErrorInfo}";
}
