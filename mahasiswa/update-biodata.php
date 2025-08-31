<?php
include "koneksi-db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim           = $_POST['nim'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];

    $sql = "UPDATE biodata 
            SET nama_lengkap='$nama_lengkap', 
                jenis_kelamin='$jenis_kelamin', 
                tanggal_lahir='$tanggal_lahir' 
            WHERE nim='$nim'";

    if (mysqli_query($koneksi, $sql)) {
        echo "Data berhasil diupdate <br>";
        echo "<a href='list-biodata.php'>Lihat Data</a>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
