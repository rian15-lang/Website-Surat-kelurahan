<?php
include '../../includes/auth.php';
include '../../config/database.php';

$latitude  = mysqli_real_escape_string($con,$_POST['latitude']);
$longitude = mysqli_real_escape_string($con,$_POST['longitude']);

mysqli_query($con,"UPDATE desa 
                   SET latitude='$latitude',
                       longitude='$longitude'");

echo "<script>
    alert('Lokasi berhasil diperbarui');
    window.location='../peta_desa.php';
</script>";
?>
