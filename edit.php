<?php
session_start();
include 'koneksi.php';
$id_alumni = $_GET['id_alumni'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id_alumni='$id_alumni'"));
if (isset($_POST['perbarui'])) {
    $sql = "UPDATE alumni SET 
    nama_lengkap='$_POST[nama_lengkap]',
    tahun_lulus='$_POST[tahun_lulus]',
    jurusan='$_POST[jurusan]',
    pekerjaan_saat_ini='$_POST[pekerjaan_saat_ini]',
    nomor_telepon='$_POST[nomor_telepon]',
    email='$_POST[email]',
    alamat='$_POST[alamat]'
    WHERE id_alumni='$id_alumni'";

    mysqli_query($conn, $sql);
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="./css/edit.css">
</head>

<body>

    <video autoplay muted loop id="video-bg">
        <source src="bg1.mp4" type="video/mp4">
    </video>

    <div id="content"></div>


    <div class="container-nav">
        <div class="nav">
            <h1>Manajemen Data Alumni</h1>
            <a href="index.php">Kembali</a>
        </div>
    </div>

    <main>
        <div class="container-form">
            <h2>Edit Data Alumni</h2>
            <form method="post">
                <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" placeholder="Nama" required>
                <input type="text" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" placeholder="Tahun Lulus" required>
                <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
                <input type="text" name="pekerjaan_saat_ini" value="<?= $data['pekerjaan_saat_ini'] ?>" placeholder="Pekerjaan" required>
                <input type="text" name="nomor_telepon" value="<?= $data['nomor_telepon'] ?>" placeholder="Nomor Telepon" required>
                <input type="text" name="email" value="<?= $data['email'] ?>" placeholder="Email" required>
                <textarea name="alamat" placeholder="Alamat" required> <?= $data['alamat'] ?> </textarea>
                <button type="submit" name="perbarui">Perbarui</button>
            </form>

        </div>
    </main>

</body>

</html>