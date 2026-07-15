<?php
session_start();

include "config/koneksi.php";

if(isset($_GET['kategori'])){

    $kategori = $_GET['kategori'];

    $data = mysqli_query($conn,"
    SELECT * FROM event
    WHERE status='Disetujui'
    AND kategori='$kategori'
    ORDER BY id DESC");

}else{

    $data = mysqli_query($conn,"
    SELECT * FROM event
    WHERE status='Disetujui'
    ORDER BY id DESC");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Event Kampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
        .kategori-menu{

display:flex;

justify-content:center;

gap:15px;

flex-wrap:wrap;

margin:35px 0;

}

.kategori-btn{

text-decoration:none;

padding:12px 28px;

border-radius:50px;

background:rgba(255,255,255,.55);

backdrop-filter:blur(15px);

color:#4A90E2;

font-weight:700;

transition:.3s;

box-shadow:0 5px 15px rgba(0,0,0,.10);

}

.kategori-btn:hover{

background:#A8D8FF;

color:white;

transform:translateY(-3px);

}

.kategori-btn.active{

background:linear-gradient(90deg,#A8D8FF,#F7A8C4);

color:white;

}

@import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap');

*{
    font-family:'Quicksand',sans-serif;
}

html{
    scroll-behavior:smooth;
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

/* Bubble Background */

body::before,
body::after{
    content:"";
    position:fixed;
    border-radius:50%;
    filter:blur(20px);
    z-index:-1;
}

body::before{
    width:350px;
    height:350px;
    background:#FFD6E8;
    top:-120px;
    left:-120px;
    animation:float1 8s ease-in-out infinite;
}

body::after{
    width:280px;
    height:280px;
    background:#F8D8FF;
    bottom:-100px;
    right:-80px;
    animation:float2 10s ease-in-out infinite;
}

@keyframes float1{

0%{
transform:translateY(0px);
}

50%{
transform:translateY(35px);
}

100%{
transform:translateY(0px);
}

}

@keyframes float2{

0%{
transform:translateY(0px);
}

50%{
transform:translateY(-30px);
}

100%{
transform:translateY(0px);
}

}

/* Navbar */

.navbar{

background:rgba(255,255,255,.45)!important;

backdrop-filter:blur(18px);

box-shadow:0 8px 25px rgba(0,0,0,.12);

}

.navbar-brand{

font-weight:700;

font-size:28px;

color:#F57BAE!important;

}

/* Hero */

.hero{

margin:40px;

padding:90px;

border-radius:35px;

background:rgba(255,255,255,.40);

backdrop-filter:blur(18px);

box-shadow:0 20px 40px rgba(0,0,0,.12);

text-align:center;

}

.hero h1{

font-size:55px;

font-weight:700;

color:#F26CA7;

}

.hero p{

font-size:20px;

color:#777;

}

/* Card */

.card{

background:rgba(255,255,255,.45);

backdrop-filter:blur(18px);

border:none;

border-radius:25px;

overflow:hidden;

transition:.35s;

box-shadow:0 15px 35px rgba(0,0,0,.12);

}

.card:hover{

transform:translateY(-12px);

box-shadow:0 25px 45px rgba(255,182,193,.35);

}

.card img{

height:230px;

object-fit:cover;

transition:.4s;

}

.card:hover img{

transform:scale(1.05);

}

/* Badge */

.badge{

background:#F7A8C4!important;

font-size:13px;

padding:8px 15px;

border-radius:30px;

}

/* Tombol */

.btn-primary{

background:#F7A8C4;

border:none;

border-radius:30px;

padding:10px 25px;

font-weight:bold;

transition:.3s;

}

.btn-primary:hover{

background:#EC7FA9;

transform:scale(1.05);

}

/* Tombol Navbar */

.btn-navbar{

    background:#F8A8C8;

    color:white;

    border:none;

    border-radius:30px;

    padding:10px 22px;

    font-weight:700;

    box-shadow:0 8px 20px rgba(248,168,200,.35);

    transition:.3s;

}

.btn-navbar:hover{

    background:#EC7FA9;

    color:white;

    transform:translateY(-3px);

    box-shadow:0 15px 30px rgba(236,127,169,.45);

}

/* Footer */

footer{

margin-top:80px;

background:linear-gradient(90deg,#FFDCEB,#FFEAF5);

padding:35px;

text-align:center;

color:#F26CA7;

font-weight:600;

}

/* Judul */

.section-title{

font-weight:700;

color:#F26CA7;

margin-bottom:40px;

}

</style>

</head>

<body>
    <div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

<div class="container">

<a class="navbar-brand fw-bold fs-4" href="index.php">

SMART EVENT KAMPUS

</a>


<div class="d-flex gap-2">
    

<a href="ajukan_event.php" class="btn btn-navbar">
    <i class="fa-solid fa-paper-plane"></i> Ajukan Event
</a>

<?php if(isset($_SESSION['login'])){ ?>

<a href="login.php" class="btn btn-navbar">
    <i class="fa-solid fa-user-lock"></i>
    Login
</a>
</a>

<?php } ?>

</div>
</div>

</nav>

<!-- Hero -->

<section class="hero">

<h1>
Smart Event Campus
</h1>

<p>

Temukan seminar, workshop, lomba, dan berbagai event kampus dengan mudah 

</p>
<div class="kategori-menu">


<a href="index.php?kategori=Seminar" class="kategori-btn">
Seminar
</a>

<a href="index.php?kategori=Workshop" class="kategori-btn">
Workshop
</a>

<a href="index.php?kategori=Lomba" class="kategori-btn">
Lomba
</a>

<a href="index.php?kategori=Pelatihan" class="kategori-btn">
Pelatihan
</a>

</div>

<a href="index.php#event"
class="btn btn-primary">
Lihat Event
</a>

</section>

</div>

</section>

<!-- Event -->

<div class="container mt-5" id="event">

<h2 class="text-center fw-bold mb-5">

Event Kampus Terbaru

</h2>

<div class="row">

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<?php if($row['gambar']!=""){ ?>

<img src="uploads/<?= $row['gambar']; ?>" class="card-img-top">

<?php } ?>

<div class="card-body">

<span class="badge bg-success mb-2">

<?= $row['kategori']; ?>

</span>

<h4 class="fw-bold text-primary">

<?= $row['nama_event']; ?>

</h4>

<p>

<?= date('d F Y', strtotime($row['tanggal'])); ?>

</p>

<p>

 <?= $row['lokasi']; ?>

</p>

<a href="detail.php?id=<?= $row['id']; ?>"

class="btn btn-primary rounded-pill">

Lihat Detail

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- Footer -->

<footer>

<div class="container text-center">

<h5 class="fw-bold">

SMART EVENT KAMPUS

</h5>

<p>

Sistem Informasi Event Kampus

</p>

<small>

© 2026 | UAS Pengembangan Web

</small>

</div>

</footer>

</body>

</html>