<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4>Tambah Data Mahasiswa</h4>
    </div>

    <div class="card-body">

        <?php
        if (isset($_POST['simpan'])) {

            $nim        = mysqli_real_escape_string($koneksi, $_POST['nim']);
            $nama       = mysqli_real_escape_string($koneksi, $_POST['nama_mhs']);
            $tgl        = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
            $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);

            // Cek jika NIM sudah ada
            $cekNim = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
            if (mysqli_num_rows($cekNim) > 0) {
                echo "<div class='alert alert-danger'>NIM sudah terdaftar! Gunakan NIM lain.</div>";
            } else {
                // Simpan data
                $simpan = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama_mhs, tgl_lahir, alamat) VALUES ('$nim', '$nama', '$tgl', '$alamat')");

                if ($simpan) {
                    echo "<div class='alert alert-success'>Data berhasil disimpan!</div>";
                    echo "<script>setTimeout(() => { window.location='index.php'; }, 1500);</script>";
                } else {
                    echo "<div class='alert alert-danger'>Terjadi kesalahan saat menyimpan data.</div>";
                }
            }
        }
        ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama_mhs" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

</div>

</body>
</html>