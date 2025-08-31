<?php
include "koneksi-db.php";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $result = mysqli_query($koneksi, "SELECT * FROM biodata WHERE nim='$nim'");
    $data = mysqli_fetch_assoc($result);
} else {
    die("NIM tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>
    <p><b>NIM:</b> <?php echo $data['nim']; ?></p>
    <p><b>Nama:</b> <?php echo $data['nama_lengkap']; ?></p>
    <p><b>Jenis Kelamin:</b> <?php echo $data['jenis_kelamin']; ?></p>
    <p><b>Tanggal Lahir:</b> <?php echo $data['tanggal_lahir']; ?></p>

    <a href="list-biodata.php"><button>Kembali ke List</button></a><br><br>
    <a href='biodata.php'><button>Kembali ke bagian Input</button></a>
</body>
</html>
