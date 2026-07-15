<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query)>0){

        $_SESSION['login']=true;

        header("Location: admin/dashboard.php");
        exit;

    }else{

        $error="Username atau Password salah!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin</title>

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

    background:url("assets/img/bg-login.png") no-repeat center center fixed;
    background-size:cover;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

}

body::before{

    content:"";

    position:fixed;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:rgba(255,255,255,.25);

    backdrop-filter:blur(4px);

    z-index:-1;

}

.login-box{

    width:420px;

    background:rgba(255,255,255,.40);

    backdrop-filter:blur(18px);

    border-radius:30px;

    overflow:hidden;

    box-shadow:0 20px 45px rgba(0,0,0,.15);

}

.login-header{

    background:linear-gradient(135deg,#F8BBD0,#A7D8FF);

    text-align:center;

    padding:30px;

}

.login-header h2{

    color:white;

    font-weight:bold;

    margin-bottom:5px;

}

.login-header p{

    color:white;

    margin:0;

    opacity:.9;

}

.login-body{

    padding:35px;

}

label{

    font-weight:600;

    color:#666;

}

.form-control{

    border-radius:15px;

    padding:12px;

    border:1px solid #ddd;

}

.form-control:focus{

    border-color:#A7D8FF;

    box-shadow:0 0 10px rgba(167,216,255,.5);

}

.btn-login{

    width:100%;

    background:linear-gradient(135deg,#A7D8FF,#F8BBD0);

    border:none;

    color:white;

    padding:12px;

    font-size:17px;

    font-weight:600;

    border-radius:30px;

    transition:.3s;

}

.btn-login:hover{

    transform:translateY(-2px);

    box-shadow:0 10px 20px rgba(0,0,0,.15);

}

.alert{

    border-radius:15px;

}

</style>

</head>

<body>

<div class="login-box">

<div class="login-header">

<h2>LOGIN ADMIN</h2>

<p>Smart Event Campus</p>

</div>

<div class="login-body">

<?php

if(isset($error)){

echo "<div class='alert alert-danger'>$error</div>";

}

?>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-4">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login">

Login

</button>

</form>

</div>

</div>

</body>

</html>