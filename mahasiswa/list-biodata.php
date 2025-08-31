<?php
include "koneksi-db.php";

$result = mysqli_query($koneksi, "SELECT * FROM biodata");
?>

<!DOCTYPE html>
<html>
<head>
    <title>List Biodata Mahasiswa</title>
</head>
<body>
    <h2>List Biodata Mahasiswa</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>NIM</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['nim']; ?></td>
            <td><?php echo $row['nama_lengkap']; ?></td>
            <td><?php echo $row['jenis_kelamin']; ?></td>
            <td><?php echo $row['tanggal_lahir']; ?></td>
            <td>
                <a href="detail-biodata.php?nim=<?php echo $row['nim']; ?>">Detail</a> |
                <a href="edit-biodata.php?nim=<?php echo $row['nim']; ?>">Edit</a> |
                <a href="delete-biodata.php?nim=<?php echo $row['nim']; ?>" onclick="return confirm('Konfirmasi');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br><br><a href='biodata.php'><button>Kembali ke bagian Input</button></a>
</body>
</html>
