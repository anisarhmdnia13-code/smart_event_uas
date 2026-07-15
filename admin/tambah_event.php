<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama=$_POST['nama_event'];
    $kategori=$_POST['kategori'];
    $tanggal=$_POST['tanggal'];
    $lokasi=$_POST['lokasi'];
    $deskripsi=$_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    
    move_uploaded_file($tmp, "../uploads/" . $gambar);

    mysqli_query($conn,"INSERT INTO event
    (nama_event,kategori,tanggal,lokasi,deskripsi,gambar)
    VALUES
    ('$nama','$kategori','$tanggal','$lokasi','$deskripsi','$gambar')");

    echo "<script>
    alert('Data berhasil ditambahkan');
    window.location='data_event.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    background:url("../assets/img/bg-admin.jpg");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    min-height:100vh;

}

body::before{

content:"";

position:fixed;

top:0;
left:0;

width:100%;
height:100%;

background:rgba(255,255,255,.30);

backdrop-filter:blur(4px);

z-index:-1;

}

.form-box{

max-width:850px;

margin:50px auto;

padding:40px;

background:rgba(255,255,255,.45);

backdrop-filter:blur(18px);

border-radius:30px;

box-shadow:0 15px 35px rgba(0,0,0,.15);

}

h2{

color:#D96C9D;

font-weight:700;

margin-bottom:25px;

text-align:center;

}

label{

font-weight:600;

color:#555;

margin-bottom:5px;

}

.form-control{

border-radius:15px;

padding:12px;

border:1px solid #ddd;

}

.form-control:focus{

box-shadow:0 0 10px rgba(91,192,235,.4);

border-color:#5BC0EB;

}

.btn{

border-radius:30px;

padding:10px 25px;

font-weight:600;

transition:.3s;

}

.btn:hover{

transform:translateY(-2px);

}

.btn-success{

background:#5BC0EB;

border:none;

}

.btn-success:hover{

background:#4EA8FF;

}

.btn-secondary{

background:#8B8B8B;

border:none;

}

</style>
</head>

<body>


<div class="container">

<div class="form-box">
<h2>Tambah Event</h2>

<p class="text-center text-muted mb-4">

Tambahkan seminar, workshop, lomba atau pelatihan baru ke website.

</p>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Event</label>
<input type="text" name="nama_event" class="form-control" required>
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="kategori" class="form-control" required>

<option value="">-- Pilih Kategori --</option>

<option>Seminar</option>

<option>Workshop</option>

<option>Lomba</option>

<option>Pelatihan</option>

</select>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="mb-3">
<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control" required>
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control"></textarea>
</div>

<div class="mb-3">
    <label>Gambar Event</label>
    <input type="file" name="gambar" class="form-control">
</div>

<button type="submit" name="simpan" class="btn btn-success">
Simpan
</button>

<a href="data_event.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

</div>
</body>
</html>