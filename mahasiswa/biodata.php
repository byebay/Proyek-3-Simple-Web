<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata Mahasiswa</title>
</head>
<body>
    <h2>Form Biodata Mahasiswa</h2>
    <form method="POST" action="biodata-db.php">
        <label>NIM:</label><br>
        <input type="number" name="nim" required><br><br>

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" required><br><br>

        <input type="submit" value="Simpan"><br><br>

    </form>
    <a href="list-biodata.php"><button>List Mahasiswa</button></a>
</body>
</html>
