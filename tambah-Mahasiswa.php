<?php 
session_start();
if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}
$title = 'Tambah Mahasiswa';

include "layout/header.php"; 



if (isset($_POST['tambah'])) {
    if (create_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}

?>

<div class="container mt-3">
    <h1>Tambah Data Mahasiswa</h1>
    <hr>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required>
        </div>
        <div class="mb-3">
            <label for="prodi" class="form-label">Prodi</label>
               <label for="jk" class="form-label">Pilih Prodi</label>
            <select class="form-select" name="prodi" id="prodi" required>
                <option value="">Pilih Prodi</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Manajemen Informatika">Manajemen Informatika</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jk" id="jk" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Telephone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Telephone Mahasiswa..." required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat" id="alamat" ></textarea>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email Mahasiswa..." required>
        </div>
         <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto Mahasiswa..." onchange="previewImg()" required>
             <img src="aset/img/<?= $mahasiswa['foto']; ?>" alt="" class="img-thumbnail img-preview mt-2" width="100px">
        </div>

       

        <input type="submit" class="btn btn-primary" name="tambah" style="float: right">
    </form>
 </div>

 <script>
    function previewImg() {
        const foto = document.querySelector('#foto');
        const imgPreview = document.querySelector('.img-preview');

        const fileFoto = new FileReader();
        fileFoto.readAsDataURL(foto.files[0]);

        fileFoto.onload = function(e) {
            imgPreview.src = e.target.result;
        }
    }
<?php include "layout/footer.php"; ?>
