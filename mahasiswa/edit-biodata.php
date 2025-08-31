<?php
include "koneksi-db.php";

if (!isset($_GET['nim'])) {
    die("NIM tidak ditemukan.");
}

$nim = $_GET['nim'];
$result = mysqli_query($koneksi, "SELECT * FROM biodata WHERE nim='$nim'");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Biodata</title>
</head>
<body>
    <h2>Edit Biodata Mahasiswa</h2>
    <form method="POST" action="update-biodata.php">
        <input type="hidden" name="nim" value="<?php echo $data['nim']; ?>">

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="<?php echo $data['nama_lengkap']; ?>" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="L" <?php if($data['jenis_kelamin']=='L') echo 'selected'; ?>>Laki-laki</option>
            <option value="P" <?php if($data['jenis_kelamin']=='P') echo 'selected'; ?>>Perempuan</option>
        </select><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>" required><br><br>

        <input type="submit" value="Update">
    </form>
    <a href="list-biodata.php"><button>Kembali ke List</button></a>
</body>
</html>
