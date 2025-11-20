
<?php
include 'koneksi.php';

// Pastikan ada parameter id
if (isset($_GET['id_alumni'])) {
    $Id_Alumni = intval($_GET['id_alumni']);

    // Hapus data
    mysqli_query($conn, "DELETE FROM alumni WHERE id_alumni = $Id_Alumni");

    // Menyusun ulang ID agar urut lagi dari 1
    mysqli_query($conn, "SET @num := 0");
    mysqli_query($conn, "UPDATE alumni SET id_alumni = @num := @num + 1 ORDER BY id_alumni");

    // Reset auto increment agar lanjut dari ID terakhir
    mysqli_query($conn, "ALTER TABLE alumni AUTO_INCREMENT = 1");
}

// Kembali ke halaman utama
header("location: index.php");
exit;
