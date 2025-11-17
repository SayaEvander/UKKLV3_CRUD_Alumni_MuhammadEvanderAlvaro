<?php
Include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id = $id"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit alumni</title>
    <link rel = "stylesheet" href = "style.css">
</head>
<body>
    <h2>Edit Data Alumni</h2>
    <form method = "POST">
        <input type="text" name="Nama" value="<?= $data['Nama_Lengkap'] ?>" required>
        <input type="number" name="Tahun Lulus" value="<?= $data['Tahun_Lulus'] ?>" required>
        <input type="text" name="Jurusan" value="<?= $data['Jurusan'] ?>" required>
        <input type="text" name="Pekerjaan Saat Ini" value="<?= $data['Pekerjaan_Saat_Ini'] ?>" required>
        <input type="text" name="Nomor Telepon" value=<? $data['Nomor_Telepon'] ?> required>
        <input type="text" name="Email" value="<?= $data['Email'] ?>" required>
        <input type="text" name="Alamat" value="<?= $data['Alamat'] ?>" required>
        <button type="submit" name="update">Update</button>
    </form>

     <?php
    if (isset($_POST['update'])) {
        $sql = "UPDATE alumni SET
            Nama='$_POST[Nama_Lengkap]', Tahun Lulus='$_POST[Tahun_Lulus]', Jurusan='$_POST[Jurusan]',Pekerjaan Saat Ini='$_POST[Pekerjaan_Saat_Ini]',
            Nomor Telepon='$_POST[Nomor_Telepon]', Email='$_POST[Email]',
            Alamat='$_POST[Alamat]'
            WHERE id=$id";
        mysqli_query($conn, $sql);
        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>
</html>