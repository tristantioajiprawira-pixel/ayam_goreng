<?php
session_start();

if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}

if (!isset($_SESSION["level"]) || $_SESSION['level'] != '1' && $_SESSION['level'] != '2') {
  echo "<script>
  alert('Anda Tidak Punya Akses Ke Halaman Ini');
    document.location.href = 'crud-modal.php';
  </script>";
  exit;
}

$title = 'Data Barang';

include "layout/header.php"; 

$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");

?> 





    <div class="container mt-3">
        <h1>Data barang</h1>
        <hr>
        <a href="tambah-barang.php" class="btn btn-primary mb-3">
          <i class="fa-solid fa-circle-plus"></i> Tambah Barang
        </a>
        <table class="table table-bordered table-striped" id="example">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Jumlah</th>
      <th scope="col">Harga</th>
      <th scope="col">Barcode</th>
      <th scope="col">Tanggal</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1; ?>
    <?php foreach ($data_barang as $barang) : ?>

    <tr>
      <th><?= $no++; ?></th>
      <td><?= $barang['nama']; ?></td>
      <td><?= $barang['jumlah']; ?></td>
      <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
      <td class="text-center">
        <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>& print=true">
      </td>
      <td><?= date("d/m/Y' | H:i:s", strtotime($barang['tanggal'])); ?></td>
      <td width="135" class="text-center" >
        <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-sm btn-success">Edit</a>
        <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Data Barang Akan Di hapus??');">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?> 
  </tbody>
</table>
  </div>
   <?php include "layout/footer.php"; ?>