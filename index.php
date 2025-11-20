<?php
include 'koneksi.php';

// Jika melakukan pencarian
$cari = "";
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $query = mysqli_query($conn, "SELECT * FROM alumni 
                                  WHERE nama_lengkap LIKE '%$cari%' 
                                  OR jurusan LIKE '%$cari%' 
                                  OR pekerjaan_saat_ini LIKE '%$cari%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM alumni ORDER BY id_alumni DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; }
        .header { background: #0056b3; color: white; padding: 15px; text-align: center; font-size: 22px; }
        .container { width: 90%; margin: auto; margin-top: 30px; background: white; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ccc; }
        th { background: #007bff; color: white; padding: 10px; }
        td { padding: 8px; text-align: center; }
        .btn-tambah { background: #28a745; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none; }
        .btn-edit { background: #ffc107; padding: 5px 10px; border-radius: 5px; color: black; text-decoration: none; }
        .btn-hapus { background: #dc3545; padding: 5px 10px; border-radius: 5px; color: white; text-decoration: none; }
        .search-box { margin-bottom: 15px; }
        input[type="text"] { width: 250px; padding: 8px; }
        .btn-cari { padding: 8px 12px; background: #17a2b8; color: white; border: none; border-radius: 5px; }
    </style>
</head>

<body>

<div class="header">APLIKASI DATA ALUMNI</div>

<div class="container">

    <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>

    <a href="tambah.php" class="btn-tambah">TAMBAH DATA</a>

    <form method="GET" class="search-box">
        <input type="text" name="cari" placeholder="Pencarian data..." value="<?= $cari ?>">
        <button class="btn-cari">Cari Data</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <!-- <th>id_alumni</th> -->
            <th>nama_lengkap</th>
            <th>tahun_lulus</th>
            <th>jurusan</th>
            <th>pekerjaan_saat_ini</th>
            <th>nomor_telepon</th>
            <th>email</th>
            <th>alamat</th>
            <th>aksi</th>
        </tr>

        <?php
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $row['id_alumni'] ?></td> <!-- id_alumni asli -->
            <td><?= $row['nama_lengkap'] ?></td>
            <td><?= $row['tahun_lulus'] ?></td>
            <td><?= $row['jurusan'] ?></td>
            <td><?= $row['pekerjaan_saat_ini'] ?></td>
            <td><?= $row['nomor_telepon'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td>
                <a class="btn-edit" href="edit.php?id_alumni=<?= $row['id_alumni'] ?>">Edit</a>
                <a class="btn-hapus" href="hapus.php?id_alumni=<?= $row['id_alumni'] ?>" 
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php 
            }
        } else { 
        ?>
        <tr>
            <td colspan="10">Data tidak ditemukan</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
