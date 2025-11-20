<?php
$host       = "localhost";
$user       = "root";
$pass       = "";
$database   = "db_alumni_stella."; 

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>