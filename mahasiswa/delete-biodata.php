<?php
include "koneksi-db.php";

if (!isset($_GET['nim'])) {
    die("NIM tidak ditemukan.");
}

$nim = $_GET['nim'];

$sql = "DELETE FROM biodata WHERE nim='$nim'";

if (mysqli_query($koneksi, $sql)) {
    echo "Data berhasil dihapus <br>";
    echo "<a href='list-biodata.php'>Kembali ke List</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
