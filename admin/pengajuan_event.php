<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

// Proses Terima Event
if(isset($_GET['terima'])){

    $id = $_GET['terima'];

    $ambil = mysqli_query($conn,"SELECT * FROM pengajuan_event WHERE id='$id'");
    $row = mysqli_fetch_assoc($ambil);

    mysqli_query($conn,"INSERT INTO event
    (nama_event,kategori,tanggal,lokasi,deskripsi,gambar,status)
    VALUES
    (
    '{$row['nama_event']}',
    '{$row['kategori']}',
    '{$row['tanggal']}',
    '{$row['lokasi']}',
    '{$row['deskripsi']}',
    '{$row['gambar']}',
    'Disetujui'
    )");

    mysqli_query($conn,"DELETE FROM pengajuan_event WHERE id='$id'");

    echo "<script>
    alert('Event berhasil disetujui');
    window.location='pengajuan_event.php';
    </script>";

    exit;
}



// Proses Tolak Event
if(isset($_GET['tolak'])){

    $id = $_GET['tolak'];

    mysqli_query($conn,"DELETE FROM pengajuan_event WHERE id='$id'");

    echo "<script>
    alert('Pengajuan ditolak');
    window.location='pengajuan_event.php';
    </script>";

    exit;
}

// Ambil semua pengajuan dari mahasiswa
$data = mysqli_query($conn,"
SELECT * FROM pengajuan_event
ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Pengajuan Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
background:rgba(255,255,255,.35);
backdrop-filter:blur(4px);
z-index:-1;

}

.navbar{

background:rgba(255,255,255,.45)!important;
backdrop-filter:blur(18px);
box-shadow:0 10px 25px rgba(0,0,0,.12);

}

.navbar-brand{

font-size:28px;
font-weight:bold;
color:#F48FB1!important;

}

.table-box{

margin-top:40px;
background:rgba(255,255,255,.55);
backdrop-filter:blur(18px);
padding:35px;
border-radius:25px;
box-shadow:0 10px 30px rgba(0,0,0,.15);

}

.table{

background:white;
border-radius:20px;
overflow:hidden;

}

th{

background:#F8BBD0;
color:#8B5E83;

}

.btn{

border-radius:30px;

}

h2{

color:#D96C9D;
font-weight:bold;

}

.badge{

font-size:14px;
padding:8px 15px;

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

SMART EVENT CAMPUS

</a>

<div>

<a href="dashboard.php" class="btn btn-primary me-2">

Dashboard

</a>

<a href="data_event.php" class="btn btn-success me-2">

Data Event

</a>

<a href="pengajuan_event.php" class="btn btn-warning me-2">

Pengajuan

</a>

<a href="../index.php" class="btn btn-info me-2">

Website

</a>

<a href="../logout.php" class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container">

<div class="table-box">

<h2 class="mb-4">

Pengajuan Event Mahasiswa

</h2>

<table class="table table-bordered align-middle">

<thead>

<tr>

<th>No</th>

<th>Nama Event</th>

<th>Kategori</th>

<th>Tanggal</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_event']; ?></td>

<td>

<span class="badge bg-primary">

<?= $row['kategori']; ?>

</span>

</td>

<td>

<?= date('d F Y',strtotime($row['tanggal'])); ?>

</td>

<td>

<span class="badge bg-warning text-dark">

Menunggu

</span>

</td>

<td>

<a href="?terima=<?= $row['id']; ?>"

class="btn btn-success btn-sm"

onclick="return confirm('Setujui event ini?')">

<i class="fa-solid fa-check"></i>

Terima

</a>

<a href="?tolak=<?= $row['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Tolak event ini?')">

<i class="fa-solid fa-xmark"></i>

Tolak

</a>

</td>

</tr>

<?php } ?>

<?php

if(mysqli_num_rows($data)==0){

?>

<tr>

<td colspan="6" class="text-center p-4">

<h5 class="text-muted">
Tidak ada pengajuan event yang menunggu.

</h5>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<div class="text-end mt-4">

<a href="dashboard.php" class="btn btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Kembali ke Dashboard

</a>

</div>

</div>

</div>

</body>

</html>
