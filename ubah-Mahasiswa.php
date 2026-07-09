<?php
session_start();
if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}
$title = 'Ubah Mahasiswa';

include "layout/header.php"; 



$id_mahasiswa = (int)$_GET['id_mahasiswa'];

$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah!');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}

?>

<div class="container mt-3">
    <h1>Edit Data Mahasiswa</h1>
    <hr>
    <form action="" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa'] ?>">
    <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto'] ?>">

              <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required value="<?= $mahasiswa['nama']; ?>">
        </div>
        <div class="mb-3">
            <label for="prodi" class="form-label">Prodi</label>
               <label for="jk" class="form-label">Pilih Prodi</label>
            <select class="form-select" name="prodi" id="prodi" required>
                <option value="">Pilih Prodi</option>
                <option value="Teknik Informatika" <?= $mahasiswa['prodi'] === 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                <option value="Sistem Informasi" <?= $mahasiswa['prodi'] === 'Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
                <option value="Manajemen Informatika" <?= $mahasiswa['prodi'] === 'Manajemen Informatika' ? 'selected' : '' ?>>Manajemen Informatika</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jk" id="jk" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki" <?= $mahasiswa['jk'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $mahasiswa['jk'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Telephone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Telephone Mahasiswa..." required value="<?= $mahasiswa['telephone']; ?>">
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" placeholder="Alamat Mahasiswa..." required><?= $mahasiswa['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email Mahasiswa..." required value="<?= $mahasiswa['email']; ?>">
        </div>
         <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto Mahasiswa...">
            <P>
                <small>Foto sebelumnya</small><br>
                <img src="aset/img/<?= $mahasiswa['foto'];?>" alt="foto" width="50%">
            </P>
        </div>
        
        <input type="submit" class="btn btn-primary" name="ubah" style="float: right">
    </form>
 </div>

<?php include "layout/footer.php"; ?>
