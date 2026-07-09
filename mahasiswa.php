<?php
session_start();
if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}

if (!isset($_SESSION["level"]) || $_SESSION['level'] != '1' && $_SESSION['level'] != '3') {
  echo "<script>
  alert('Anda Tidak Punya Akses Ke Halaman Ini');
    document.location.href = 'crud-modal.php';
  </script>";
  exit;
}

$title = "Data Mahasiswa";

include "layout/header.php";



$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");

?>


 <div class="container mt-3">
        <h1>Data Mahasiswa</h1>
        <hr>
        <a href="tambah-Mahasiswa.php" class="btn btn-primary mb-3"> <i class="fa-solid fa-circle-plus"></i> Tambah Data</a>

        <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3"> <i class="fa-solid fa-file-excel"></i> Download Excel</a>

        <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3"> <i class="fa-solid fa-file-pdf"></i> Download PDF</a>


        <table class="table table-bordered table-striped" id="example">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Prodi</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Telephone</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1; ?>
    <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
      <tr>
        <th><?= $no++; ?></th>
        <td><?= $mahasiswa['nama']; ?></td>
        <td><?= $mahasiswa['prodi']; ?></td>
        <td><?= $mahasiswa['jk']; ?></td>
        <td><?= $mahasiswa['telephone']; ?></td>
        <td width="10%" class="text-center">
            <a href="detail-Mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-sm btn-info">Detail</a>
          <a href="ubah-Mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-sm btn-success">Edit</a>
          <a href="hapus-Mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Data Mahasiswa Akan Di hapus??');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
  </div>

<?php include "layout/footer.php"; ?>   

