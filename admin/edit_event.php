<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM event WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama=$_POST['nama_event'];
    $kategori=$_POST['kategori'];
    $tanggal=$_POST['tanggal'];
    $lokasi=$_POST['lokasi'];
    $deskripsi=$_POST['deskripsi'];

    $gambarLama=$row['gambar'];

    if($_FILES['gambar']['name']!=""){

        if($gambarLama!=""){
            unlink("../uploads/".$gambarLama);
        }

        $gambar=$_FILES['gambar']['name'];
        $tmp=$_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp,"../uploads/".$gambar);

    }else{

        $gambar=$gambarLama;

    }

    mysqli_query($conn,"UPDATE event SET

    nama_event='$nama',
    kategori='$kategori',
    tanggal='$tanggal',
    lokasi='$lokasi',
    deskripsi='$deskripsi',
    gambar='$gambar'

    WHERE id='$id'");

    echo "<script>
    alert('Data berhasil diupdate');
    window.location='data_event.php';
    </script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Event</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Event</label>
<input type="text" name="nama_event" class="form-control" value="<?= $row['nama_event']; ?>">
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control" value="<?= $row['kategori']; ?>">
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>">
</div>

<div class="mb-3">
<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control" value="<?= $row['lokasi']; ?>">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control"><?= $row['deskripsi']; ?></textarea>
</div>

<div class="mb-3">

<label>Gambar Lama</label><br>

<?php if($row['gambar']!=""){ ?>

<img src="../uploads/<?= $row['gambar']; ?>" width="150">

<?php } ?>

</div>

<div class="mb-3">

<label>Ganti Gambar</label>

<input type="file" name="gambar" class="form-control">

</div>

<button class="btn btn-success" name="update">
Update
</button>

<a href="data_event.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>