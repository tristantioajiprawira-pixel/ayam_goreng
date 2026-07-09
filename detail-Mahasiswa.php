<?php
session_start();

if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}

include "layout/header.php";

$title = "Detail Mahasiswa";

$id_mahasiswa = (int)$_GET['id_mahasiswa'];

$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

?>


 <div class="container mt-5">
        <h1>Data <?= $mahasiswa['nama'];?></h1>
        <hr>
        
        <table class="table table-bordered table-striped" >
                <tr>
                    <td>Nama</td>
                    <td>: <?= $mahasiswa['nama'];?></td>
                </tr>

                 <tr>
                    <td>Program Studi</td>
                    <td>: <?= $mahasiswa['prodi'];?></td>
                </tr>
                 <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <?= $mahasiswa['jk'];?></td>
                </tr>
                 <tr>
                    <td>Telephone</td>
                    <td>: <?= $mahasiswa['telephone'];?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?= $mahasiswa['alamat'];?></td>
                </tr>
                 <tr>
                    <td>Email</td>
                    <td>: <?= $mahasiswa['email'];?></td>
                </tr>
                 <tr>
                    <td width="50%">Foto</td>
                    <td>
                        <a href="aset/img/<?= $mahasiswa['foto'];?>">
                        <img src="aset/img/<?= $mahasiswa['foto'];?>" alt="foto" width="50%">
                        </a>
                    </td>
                </tr>


                <a href="mahasiswa.php" class="btn btn-secondary btn-sm" style="float: right ;">Kembali</a>
        </table>
  </div>

<?php include "layout/footer.php"; ?>   

