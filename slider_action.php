<?php
include '../../config/database.php';

$uploadDir = "../../assets/img/slider/";

if($_GET['action']=='load'){

    $query = mysqli_query($con,"SELECT * FROM slider ORDER BY urutan ASC");

    echo '<table class="table table-bordered">';
    echo '<tr><th>Gambar</th><th>Judul</th><th>Aksi</th></tr>';

    while($row=mysqli_fetch_assoc($query)){
        echo "<tr>
        <td><img src='../assets/img/slider/$row[gambar]' width='150'></td>
        <td>$row[judul]</td>
        <td>
        <button class='btn btn-warning btn-sm' 
        onclick='editData(`".json_encode($row)."`)'
        data-bs-toggle='modal'
        data-bs-target='#modalForm'>Edit</button>

        <button class='btn btn-danger btn-sm' onclick='hapusData($row[id])'>Hapus</button>
        </td>
        </tr>";
    }

    echo "</table>";
}

// ================= SIMPAN =================
if ($_GET['action'] == 'simpan') {
    $id = isset($_POST['id']) ? $_POST['id'] : '';  // Periksa apakah id dikirim
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];
    $urutan = $_POST['urutan'];
    $status = $_POST['status'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != '') {
        $namaFile = time() . ".jpg";
        move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $namaFile);

        if ($id != '') {
            // Jika ID ada, maka UPDATE
            $old = mysqli_fetch_assoc(mysqli_query($con, "SELECT gambar FROM slider WHERE id='$id'"));
            if (file_exists($uploadDir . $old['gambar'])) {
                unlink($uploadDir . $old['gambar']);
            }

            mysqli_query($con, "UPDATE slider SET
                judul='$judul',
                deskripsi='$deskripsi',
                gambar='$namaFile',
                link='$link',
                urutan='$urutan',
                status='$status'
                WHERE id='$id'");
        } else {
            // Jika ID kosong, maka INSERT
            mysqli_query($con, "INSERT INTO slider
                (judul, deskripsi, gambar, link, urutan, status)
                VALUES ('$judul', '$deskripsi', '$namaFile', '$link', '$urutan', '$status')");
        }

    } else {
        // Edit tanpa ganti gambar
        mysqli_query($con, "UPDATE slider SET
            judul='$judul',
            deskripsi='$deskripsi',
            link='$link',
            urutan='$urutan',
            status='$status'
            WHERE id='$id'");
    }

    echo json_encode(['status' => 'ok']);
}


// ================= HAPUS =================
if($_GET['action']=='hapus'){
    $id=$_GET['id'];
    $data=mysqli_fetch_assoc(mysqli_query($con,"SELECT gambar FROM slider WHERE id='$id'"));
    unlink($uploadDir.$data['gambar']);
    mysqli_query($con,"DELETE FROM slider WHERE id='$id'");
    echo json_encode(['status'=>'ok']);
}
