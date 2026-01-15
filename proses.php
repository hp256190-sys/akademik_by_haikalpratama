<?php 
require 'koneksi.php';



if (isset($_POST['submit'])) {

    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir= $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $prodi_id  = $_POST['prodi_id'];


    $cek = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('NIM sudah terdaftar! Gunakan NIM lain.');
            window.location='index.php?page=create';
        </script>";
        exit;
    }


    $query = "INSERT INTO mahasiswa (nim, nama_mhs, tgl_lahir, alamat, prodi_id) 
              VALUES ('$nim', '$nama_mhs', '$tgl_lahir', '$alamat', '$prodi_id')";
    $sql = mysqli_query($koneksi, $query);

    if ($sql){
        header('Location: index.php?page=datamahasiswa');
        exit();
    } else {
        echo "Gagal simpan data mahasiswa";
    }
}



if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $query = "DELETE FROM mahasiswa WHERE nim = '$nim'";
    $sql = mysqli_query($koneksi, $query);

    if ($sql) {
        header("Location: index.php?page=datamahasiswa");
        exit();
    } else {
        echo "Gagal menghapus data mahasiswa";
    }
}



if (isset($_POST['update'])) {

    $nim_lama  = $_POST['nim_lama'];
    $nim       = $_POST['nim'];
    $nama_mhs  = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat    = $_POST['alamat'];
    $prodi_id  = $_POST['prodi_id'];

    if ($nim != $nim_lama) {
        $cek = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>
                alert('NIM sudah digunakan mahasiswa lain!');
                window.location='index.php?page=edit&nim=$nim_lama';
            </script>";
            exit;
        }
    }

    $query = "UPDATE mahasiswa SET
                nim='$nim',
                nama_mhs='$nama_mhs',
                tgl_lahir='$tgl_lahir',
                alamat='$alamat',
                prodi_id='$prodi_id'
              WHERE nim='$nim_lama'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=datamahasiswa");
        exit();
    } else {
        echo "Gagal update data mahasiswa";
    }
}


if (isset($_POST['submitp'])) {

    $nama_prodi = $_POST['nama_prodi'];
    $jenjang= $_POST['jenjang'];
    $keterangan = $_POST['keterangan'];

    $query = "INSERT INTO prodi (nama_prodi, jenjang, keterangan) 
              VALUES ('$nama_prodi','$jenjang', '$keterangan')";
    $sql = mysqli_query($koneksi, $query);

    if ($sql){
        header('Location: index.php?page=dataprodi');
        exit();
    } else {
        echo "Gagal simpan data prodi";
    }
}


if (isset($_POST['updatep'])) {

    $id = $_POST['id'];
    $nama_prodi = $_POST['nama_prodi'];
    $jenjang = $_POST['jenjang'];
    $keterangan = $_POST['keterangan'];

    $query = "UPDATE prodi SET 
                nama_prodi='$nama_prodi',
                jenjang='$jenjang',
                keterangan='$keterangan'
              WHERE id='$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=dataprodi");
        exit();
    } else {
        echo "Gagal update prodi";
    }
}


if (isset($_GET['id'])) {

    $id = $_GET['id'];

    
    $cek = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE prodi_id='$id'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Prodi tidak bisa dihapus karena masih digunakan oleh data mahasiswa!');
            window.location='index.php?page=dataprodi';
        </script>";
        exit();
    }

    $query = "DELETE FROM prodi WHERE id = '$id'";
    $sql = mysqli_query($koneksi, $query);

    if ($sql) {
        header("Location: index.php?page=dataprodi");
        exit();
    } else {
        echo "Gagal menghapus data prodi";
    }
}

?>
