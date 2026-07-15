<?php
include "config/koneksi.php";

if(isset($_POST['kirim'])){

    $nama=$_POST['nama_event'];
    $kategori=$_POST['kategori'];
    $tanggal=$_POST['tanggal'];
    $lokasi=$_POST['lokasi'];
    $deskripsi=$_POST['deskripsi'];

    $gambar="";

    if($_FILES['gambar']['name']!=""){

        $gambar=time()."_".$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "uploads/".$gambar
        );

    }

    mysqli_query($conn,"INSERT INTO pengajuan_event
    (nama_event,kategori,tanggal,lokasi,deskripsi,gambar)
    VALUES
    ('$nama','$kategori','$tanggal','$lokasi','$deskripsi','$gambar')");

    echo "<script>
    alert('Pengajuan berhasil dikirim');
    window.location='index.php';
    </script>";

}
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Ajukan Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    margin:0;

    background:
    linear-gradient(rgba(220,240,255,.35),rgba(220,240,255,.35)),
    url("assets/img/bg-admin.jpg");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    overflow-x:hidden;
    position:relative;

}

body::before{

content:"";

position:fixed;

top:0;
left:0;

width:100%;
height:100%;

background:rgba(255,255,255,.22);

backdrop-filter:blur(4px);

z-index:-1;

}

.navbar{

background:rgba(255,255,255,.45)!important;

backdrop-filter:blur(18px);

box-shadow:0 10px 30px rgba(0,0,0,.12);

}

.navbar-brand{

font-size:28px;

font-weight:700;

color:#F48FB1!important;

}

.form-box{

    max-width:900px;
    margin:50px auto;
    padding:40px;

    background:rgba(255,255,255,.50);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:30px;

    box-shadow:0 15px 35px rgba(0,0,0,.15);

}
h2{

text-align:center;

font-weight:700;

color:#D96C9D;

margin-bottom:10px;

}

.subtitle{

text-align:center;

color:#666;

margin-bottom:35px;

}

.form-label{

font-weight:600;

color:#666;

}

.form-control,
.form-select{

border-radius:15px;

padding:12px;

border:1px solid #ddd;

}

.form-control:focus,
.form-select:focus{

border-color:#9FD8FF;

box-shadow:0 0 10px rgba(159,216,255,.45);

}

textarea{

resize:none;

}

.btn{

border-radius:30px;

padding:10px 24px;

font-weight:600;

transition:.3s;

}

.btn:hover{

transform:translateY(-2px);

}

.btn-primary{

background:#6EC6FF;

border:none;

}

.btn-primary:hover{

background:#4EA8FF;

}

.btn-secondary{

background:#F48FB1;

border:none;

color:white;

}

.btn-secondary:hover{

background:#EC6CA6;

color:white;

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="index.php">

SMART EVENT CAMPUS

</a>

<a href="index.php" class="btn btn-outline-primary">

Kembali

</a>

</div>

</nav>

<div class="container">

<div class="form-box">

<h2 class="mb-4">

Ajukan Event Mahasiswa

</h2>

<p class="text-muted mb-4">

Isi formulir berikut untuk mengajukan seminar, workshop, lomba atau pelatihan.

</p>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">

Nama Event

</label>

<input type="text"

name="nama_event"

class="form-control"

placeholder="Contoh: Seminar AI"

required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select

name="kategori"

class="form-select"

required>

<option value="">-- Pilih Kategori --</option>

<option>Seminar</option>

<option>Workshop</option>

<option>Lomba</option>

<option>Pelatihan</option>

</select>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Tanggal

</label>

<input

type="date"

name="tanggal"

class="form-control"

required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Lokasi

</label>

<input

type="text"

name="lokasi"

class="form-control"

placeholder="Contoh: Aula Kampus"

required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Deskripsi Event

</label>

<textarea

name="deskripsi"

class="form-control"

rows="5"

placeholder="Jelaskan event yang akan diselenggarakan..."

required></textarea>

</div>

<div class="mb-4">

<label class="form-label">

Upload Poster / Gambar

</label>

<input

type="file"

name="gambar"

class="form-control"

accept="image/*">

</div>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">

← Kembali

</a>

<button type="submit"

name="kirim"

class="btn btn-primary">

📨 Ajukan Event

</button>

</div>

</form>

</div>

</div>

</body>

</html>