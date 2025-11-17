<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Tambah Data Alumni</h2>
    <form method="POST">
        <input type="text" name="Nama_Lengkap" placeholder="Nama Lengkap" required>
        <input type="number" name="Tahun_Lulus" placeholder="Tahun Lulus" required>
        <input type="text" name="Jurusan" placeholder="Jurusan" required>
        <input type="text" name="Pekerjaan_Saat_Ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="text" name="Nomor_Telepon" placeholder="Nomor Telepon" required>
        <input type="email" name="Email" placeholder="Email" required>
        <textarea name="Alamat" placeholder="Alamat" required></textarea>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {

        $Nama      = $_POST['Nama_Lengkap'];
        $Tahun     = $_POST['Tahun_Lulus'];
        $Jurusan   = $_POST['Jurusan'];
        $Pekerjaan = $_POST['Pekerjaan_Saat_Ini'];
        $Telepon   = $_POST['Nomor_Telepon'];
        $Email     = $_POST['Email'];
        $Alamat    = $_POST['Alamat'];

        $sql = "INSERT INTO alumni (Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat)
                VALUES ('$Nama', '$Tahun', '$Jurusan', '$Pekerjaan', '$Telepon', '$Email', '$Alamat')";

        if (mysqli_query($conn, $sql)) {
            echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>

</html>
