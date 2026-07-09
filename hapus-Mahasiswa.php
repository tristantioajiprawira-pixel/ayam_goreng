<?php
session_start();
if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}

$title = 'Hapus Mahasiswa';

include "config/app.php";

$id_mahasiswa = (int)$_GET['id_mahasiswa'];


if (delete_mahasiswa($id_mahasiswa) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'mahasiswa.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href = 'mahasiswa.php';
          </script>";
}
