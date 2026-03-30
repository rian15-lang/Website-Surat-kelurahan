<?php
include '../config/database.php';
include '../includes/auth.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Hapus data
    $hapus = mysqli_query($con, "DELETE FROM template_surat WHERE id = $id");

    if($hapus) {
        echo "<script>
            alert('Template berhasil dihapus!');
            window.location='pelayanan_surat.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus template!');
            window.location='pelayanan_surat.php';
        </script>";
    }
} else {
    header("Location: pelayanan_surat.php");
}