<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?page=home">Sistem Akademik</a>

    <div>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=home">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=mahasiswa">Data Mahasiswa</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="create.php">Tambah Data</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if ($page == 'home') {
    include 'home.php';
}

elseif ($page == 'mahasiswa') {
    // MASUKKAN isi CRUD mahasiswa (yang tadi ada di index.php)
    ?>
    
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Data Mahasiswa</h4>
        </div>
        
        <div class="card-body">

            <a href="create.php" class="btn btn-success mb-3">Tambah Data</a>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nim']; ?></td>
                        <td><?php echo $row['nama_mhs']; ?></td>
                        <td><?php echo $row['tgl_lahir']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td>
                            <a href="edit.php?nim=<?php echo $row['nim']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?nim=<?php echo $row['nim']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

    <?php
}

else {
    echo "<h4>Halaman tidak ditemukan.</h4>";
}
?>

</div>

</body>
</html>
