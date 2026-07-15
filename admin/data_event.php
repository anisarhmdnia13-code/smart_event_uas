<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM event ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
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

.table-box{

margin-top:40px;
background:rgba(255,255,255,.55);
backdrop-filter:blur(18px);
padding:35px;
border-radius:30px;
box-shadow:0 15px 35px rgba(0,0,0,.15);

}

h2{

color:#D96C9D;
font-weight:bold;

}

.table{

background:white;
overflow:hidden;
border-radius:20px;

}

.table thead{

background:#F8BBD0;
color:#fff;

}

.table th{

background:#F8BBD0;
color:#7B4665;
vertical-align:middle;

}

.table td{

vertical-align:middle;

}

.btn{

border-radius:30px;
font-weight:600;

}

.btn-secondary{

background:#6C757D;
border:none;

}

.btn-success{

background:#3CB6E8;
border:none;

}

.btn-warning{

background:#FFC857;
border:none;
color:#333;

}

.btn-danger{

background:#F4436C;
border:none;

}

img{

border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.15);

}

</style>

</head>

<body>

<div class="container">

<div class="table-box">

<h2 class="mb-4">

Data Event Kampus

</h2>

<p class="text-muted">

Kelola seluruh event yang telah disetujui oleh admin.

</p>

<div class="mb-4">

<a href="dashboard.php"
class="btn btn-secondary">

Dashboard

</a>

<a href="tambah_event.php"
class="btn btn-success">

Tambah Event

</a>

</div>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Event</th>
<th>Kategori</th>
<th>Tanggal</th>
<th>Lokasi</th>
<th>Gambar</th>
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

<td><?= $row['kategori']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['lokasi']; ?></td>

<td>

<?php if(!empty($row['gambar'])){ ?>

<img src="../uploads/<?= $row['gambar']; ?>"
     width="100"
     height="70"
     style="object-fit:cover; border-radius:8px;">

<?php }else{ ?>

<span class="text-danger">Tidak ada gambar</span>

<?php } ?>

</td>

<td>

<a href="edit_event.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
    Edit
</a>

<a href="hapus_event.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin ingin menghapus data ini?')">
    Hapus
</a>


</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
</body>
</html>