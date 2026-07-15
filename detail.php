<?php

include "config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM event WHERE id='$id'");

$row=mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>

<html>

<head>

<title><?= $row['nama_event']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<img src="uploads/<?= $row['gambar']; ?>" class="card-img-top">

<div class="card-body">

<h2><?= $row['nama_event']; ?></h2>

<hr>

<p><b>Kategori :</b> <?= $row['kategori']; ?></p>

<p><b>Tanggal :</b> <?= $row['tanggal']; ?></p>

<p><b>Lokasi :</b> <?= $row['lokasi']; ?></p>

<p><b>Deskripsi :</b></p>

<p><?= $row['deskripsi']; ?></p>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</body>

</html>