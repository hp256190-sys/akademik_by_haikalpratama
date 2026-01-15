<h1>List Data Prodi</h1>

<table class="table">
    <thead>
        <tr>
            <th class="table-primary">No</th>
            <th class="table-primary">Nama Prodi</th>
            <th class="table-primary">Jenjang</th>
            <th class="table-primary">Keterangan</th>
            <th class="table-primary">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
            require 'koneksi.php';
            $tampil = $koneksi->query("SELECT * FROM prodi");
            $i = 1;
            while($data = $tampil->fetch_assoc()) {
        ?>
        <tr>
            <td class="table-secondary"><?= $i++ ?></td>
            <td class="table-secondary"><?= $data['nama_prodi'] ?></td>
            <td class="table-secondary"><?= $data['jenjang'] ?></td>
            <td class="table-secondary"><?= $data['keterangan'] ?></td>
            <td class="table-secondary">
                <a href="index.php?id=<?= $data['id'] ?>&page=editp" class="btn btn-warning btn-sm">EDIT</a>  
                <a href="proses.php?id=<?= $data['id']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                   DELETE
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<a href="index.php?page=createp" class="btn btn-primary">Tambah Data</a>
