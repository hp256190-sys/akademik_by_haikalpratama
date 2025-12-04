<?php include 'koneksi.php';

$nim = $_GET['nim'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$row = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Edit Data Mahasiswa</h4>
    </div>

    <div class="card-body">

        <form method="post">
            <div class="mb-3">
                <label class="form-label">NIM (Tidak bisa diubah)</label>
                <input type="text" class="form-control" value="<?php echo $row['nim']; ?>" disabled>
                <input type="hidden" name="nim" value="<?php echo $row['nim']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama_mhs" class="form-control" value="<?php echo $row['nama_mhs']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $row['tgl_lahir']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?php echo $row['alamat']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Perbarui</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>

        <?php
        if (isset($_POST['update'])) {
            mysqli_query($koneksi, "UPDATE mahasiswa SET
                nama_mhs='$_POST[nama_mhs]',
                tgl_lahir='$_POST[tgl_lahir]',
                alamat='$_POST[alamat]'
                WHERE nim='$_POST[nim]' ");

            echo "<div class='alert alert-success mt-3'>Data berhasil diperbarui!</div>";
            echo "<script>setTimeout(() => { window.location='index.php'; }, 1500);</script>";
        }
        ?>

    </div>
</div>

</div>
</body>
</html>