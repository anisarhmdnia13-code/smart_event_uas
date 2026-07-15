<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM event WHERE id='$id'");
$row=mysqli_fetch_assoc($data);

if($row['gambar']!=""){

    unlink("../uploads/".$row['gambar']);

}

mysqli_query($conn,"DELETE FROM event WHERE id='$id'");

echo "<script>

alert('Data berhasil dihapus');

window.location='data_event.php';

</script>";

?>