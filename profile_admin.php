<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id_admin = $_SESSION['admin']['id'];
$id_desa  = $_SESSION['admin']['id_desa'];

// Ambil data admin berdasarkan id DAN id_desa
$query = mysqli_query($con, "
    SELECT * FROM pengguna 
    WHERE id='$id_admin' 
    AND id_desa='$id_desa'
    LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama  = mysqli_real_escape_string($con, $_POST['nama']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    // Update password jika diisi
    if(!empty($password)){
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($con,"UPDATE pengguna SET password='$password_hash' 
            WHERE id='$id_admin' AND id_desa='$id_desa'");
    }

    // Upload foto jika ada
    if(!empty($_FILES['foto']['name'])){
        $foto = time()."_".$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/img/pengguna/".$foto);

        mysqli_query($con,"UPDATE pengguna SET foto='$foto' 
            WHERE id='$id_admin' AND id_desa='$id_desa'");
    }

    // Update data utama
    mysqli_query($con,"UPDATE pengguna SET 
        nama='$nama',
        email='$email'
        WHERE id='$id_admin' AND id_desa='$id_desa'");

    echo "<script>
        alert('Profile berhasil diperbarui');
        window.location='profile_admin.php';
    </script>";
}


if(!$data){
    echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profile Pengguna</title>

<?php include 'includes/header.php'; ?>

</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">👤 Profile Pengguna</h5>
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-4 text-center">
                    <?php if($data['foto']) : ?>
                        <img src="../assets/img/pengguna/<?= $data['foto'] ?>" 
                             class="img-thumbnail mb-3" width="200">
                    <?php else : ?>
                        <img src="../assets/img/pengguna/user.png" 
                             class="img-thumbnail mb-3">
                    <?php endif; ?>
                </div>

                <div class="col-md-8">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" 
                                   class="form-control" 
                                   value="<?= htmlspecialchars($data['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" 
                                   class="form-control" 
                                   value="<?= htmlspecialchars($data['username']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" 
                                   class="form-control" 
                                   value="<?= htmlspecialchars($data['email']) ?>">
                        </div>

                        <div class="mb-3">
                            <label>Password Baru (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" 
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Foto</label>
                            <input type="file" name="foto" 
                                   class="form-control">
                        </div>

                        <button type="submit" name="update" 
                                class="btn btn-success">
                            Update Profile
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>
