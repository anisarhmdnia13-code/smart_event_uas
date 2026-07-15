<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM event"));
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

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

    background:url("../assets/img/bg-admin.jpg") center center/cover no-repeat fixed;

    min-height:100vh;

    overflow-x:hidden;

    position:relative;

}

/* Overlay */

body::before{

content:"";

position:fixed;

top:0;
left:0;

width:100%;
height:100%;

background:rgba(255,255,255,.28);

backdrop-filter:blur(3px);

z-index:0;

pointer-events:none;

}

/* Semua isi berada di atas overlay */

nav,
.container,
.footer{

position:relative;

z-index:5;

}

/* ================= NAVBAR ================= */

.navbar{

background:rgba(255,255,255,.35)!important;

backdrop-filter:blur(18px);

box-shadow:0 10px 30px rgba(0,0,0,.15);

padding:15px 0;

}

.navbar-brand{

font-size:28px;

font-weight:700;

color:#D96C9D!important;

}

/* ================= BUTTON ================= */

.btn{

border-radius:30px;

font-weight:600;

padding:9px 20px;

transition:.3s;

}

.btn:hover{

transform:translateY(-3px);

}

/* ================= DASHBOARD BOX ================= */

.dashboard-box{

margin-top:40px;

padding:40px;

background:rgba(255,255,255,.32);

backdrop-filter:blur(20px);

border-radius:30px;

box-shadow:0 15px 40px rgba(0,0,0,.15);

}

.dashboard-title{

font-size:42px;

font-weight:bold;

color:#D96C9D;

}

.dashboard-sub{

font-size:18px;

color:#8B5E83;

}

/* ================= CARD ================= */

.stat-card,
.menu-card{

background:rgba(255,255,255,.42);

backdrop-filter:blur(18px);

border:none;

border-radius:25px;

box-shadow:0 15px 35px rgba(0,0,0,.12);

transition:.35s;

}

.stat-card:hover,
.menu-card:hover{

transform:translateY(-10px);

box-shadow:0 20px 45px rgba(0, 0, 0, 0.18);

}

.stat-card{

padding:35px;

text-align:center;

}

.stat-icon{

font-size:55px;

color:#2E8BFF;

margin-bottom:15px;

}

.stat-number{

font-size:52px;

font-weight:bold;

color:#0B5ED7;

}

.menu-card{

padding:35px;

text-align:center;

}

.menu-card i{

font-size:55px;

margin-bottom:20px;

color:#2E8BFF;

}

.menu-card h4{

font-weight:600;

margin-bottom:15px;

}

/* ================= CLOUD ================= */

.cloud{

position:fixed;

background:rgba(255,255,255,.45);

height:60px;

border-radius:100px;

filter:blur(1px);

z-index:1;

animation:cloudMove linear infinite;

}

.cloud::before{

content:"";

position:absolute;

width:70px;

height:70px;

background:rgba(255,255,255,.45);

border-radius:50%;

top:-35px;

left:18px;

}

.cloud::after{

content:"";

position:absolute;

width:90px;

height:90px;

background:rgba(255,255,255,.45);

border-radius:50%;

top:-45px;

right:15px;

}

.c1{

width:220px;

top:90px;

left:-250px;

animation-duration:70s;

}

.c2{

width:170px;

top:250px;

left:-220px;

animation-duration:90s;

animation-delay:8s;

}

@keyframes cloudMove{

from{

transform:translateX(0);

}

to{

transform:translateX(1800px);

}

}

/* ================= SPARKLE ================= */

.sparkle{

position:fixed;

width:4px;

height:4px;

background:white;

border-radius:50%;

opacity:.18;

animation:twinkle 5s infinite alternate;

z-index:1;

}

.s1{left:10%;top:18%;animation-delay:0s;}
.s2{left:22%;top:10%;animation-delay:1s;}
.s3{left:48%;top:20%;animation-delay:2s;}
.s4{left:72%;top:14%;animation-delay:3s;}
.s5{left:88%;top:25%;animation-delay:4s;}
.s6{left:65%;top:40%;animation-delay:2s;}

@keyframes twinkle{

0%{

opacity:.1;

transform:scale(1);

}

100%{

opacity:.7;

transform:scale(2);

}

}

/* ================= BUTTON ================= */

.btn-primary{

background:#4EA8FF;

border:none;

}

.btn-success{

background:#5BC0EB;

border:none;

}

.btn-warning{

background:#F48FB1;

border:none;

color:#333;

}

.btn-info{

background:#8ECAE6;

border:none;

color:#003049;

}

.btn-danger{

background:#EF476F;

border:none;

}

/* ================= FOOTER ================= */

.footer{

margin-top:50px;

text-align:center;

padding:25px;

font-size:15px;

color:#555;

}

</style>

</head>

<body>

<!-- Awan -->
<div class="cloud c1"></div>
<div class="cloud c2"></div>

<!-- Sparkle -->
<div class="sparkle s1"></div>
<div class="sparkle s2"></div>
<div class="sparkle s3"></div>
<div class="sparkle s4"></div>
<div class="sparkle s5"></div>
<div class="sparkle s6"></div>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

SMART EVENT CAMPUS

</a>

<div>

<a href="dashboard.php" class="btn btn-primary me-2">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

<a href="data_event.php" class="btn btn-success me-2">

<i class="fa-solid fa-calendar-days"></i>

Data Event

</a>

<a href="pengajuan_event.php" class="btn btn-secondary me-2">
    <i class="fa-solid fa-envelope-open-text"></i>
    Pengajuan
</a>

<a href="tambah_event.php" class="btn btn-warning me-2">

<i class="fa-solid fa-plus"></i>

Tambah Event

</a>

<a href="../index.php" class="btn btn-info me-2">

<i class="fa-solid fa-globe"></i>

Lihat Event

</a>

<a href="../logout.php" class="btn btn-danger">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

</nav>

<div class="container">

<div class="dashboard-box">

<h1 class="dashboard-title">

Selamat Datang Admin 👋

</h1>

<p class="dashboard-sub">

Kelola seluruh event Smart Event Campus melalui dashboard ini.

</p>

<div class="row mt-5">

<!-- Total Event -->

<div class="col-lg-4 mb-4">

<div class="card stat-card">

<i class="fa-solid fa-calendar-check stat-icon"></i>

<h5>Total Event</h5>

<div class="stat-number">

<?php echo $total; ?>

</div>

</div>

</div>

<!-- Kelola Event -->

<div class="col-lg-4 mb-4">

<div class="card menu-card">

<i class="fa-solid fa-calendar-days"></i>

<h4>Kelola Event</h4>

<p class="text-muted">

Lihat, edit, dan hapus data event kampus.

</p>

<a href="data_event.php"

class="btn btn-primary mt-2">

Buka Data Event

</a>

</div>

</div>

<!-- Tambah Event -->

<div class="col-lg-4 mb-4">

<div class="card menu-card">

<i class="fa-solid fa-plus"></i>

<h4>Tambah Event</h4>

<p class="text-muted">

Tambahkan event baru ke website.

</p>

<a href="tambah_event.php"

class="btn btn-success mt-2">

Tambah Event

</a>

</div>

</div>

</div>

<hr class="my-5">

<div class="row">

<!-- Website -->

<div class="col-lg-6 mb-4">

<div class="card menu-card">

<i class="fa-solid fa-globe"></i>

<h4>Lihat Event</h4>

<p class="text-muted">

Melihat tampilan website seperti yang dilihat oleh pengunjung.

</p>

<a href="../index.php"

class="btn btn-info">

Buka Website

</a>

</div>

</div>

<!-- Logout -->

<div class="col-lg-6 mb-4">

<div class="card menu-card">

<i class="fa-solid fa-right-from-bracket"></i>

<h4>Logout</h4>

<p class="text-muted">

Keluar dari Dashboard Admin.

</p>

<a href="../logout.php"

class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>

<div class="footer">

<hr class="mt-5">

<p class="mb-1 fw-semibold">

🌊 Smart Event Campus Dashboard

</p>

<small>

© 2026 | UAS Pengembangan Web

</small>

</div>

</div>

<script>

const cards = document.querySelectorAll(".menu-card,.stat-card");

cards.forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.transform="translateY(-10px) scale(1.02)";

});

card.addEventListener("mouseleave",()=>{

card.style.transform="translateY(0px) scale(1)";

});

});

</script>

</body>

</html>