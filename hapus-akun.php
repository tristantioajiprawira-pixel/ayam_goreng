<?php
session_start();
if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}

$title = 'Hapus Akun';

include "config/app.php";

$id_akun = (int)$_GET['id_akun'];


if (delete_akun($id_akun) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'crud-modal.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href = 'crud-modal.php';
          </script>";
}

