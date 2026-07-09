<?php

session_start();

if (!isset($_SESSION['login'])) {
  echo "<script>
  alert('Anda Harus Login Terlebih Dahulu');
    document.location.href = 'login.php';
  </script>";
  exit;
}


$title = 'Data Akun';

include "layout/header.php"; 

$data_akun = select("SELECT * FROM akun ORDER BY id_akun ASC");

$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}
if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah!');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}
?> 





    <div class="container mt-3">
        <h1>Data Akun</h1>
        <hr>
      <?php if ($_SESSION['level'] == '1') : ?> 
        <button type="button" class="btn btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="fa-solid fa-circle-plus"></i> Tambah Data
        </button>
      <?php endif; ?>
        <table class="table table-bordered table-striped" id="example">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Username</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>

  <tbody>
            <?php $no = 1; ?>
            <?php if ($_SESSION['level'] == '1') : ?>
            <?php foreach ($data_akun as $akun) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td>Password Ter-Enkripsi</td>
                    <td width="135" class="text-center">
                       <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                        <button type="button" class="btn btn-danger mb-1" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $akun['id_akun']; ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php elseif ($_SESSION['level'] == '2' || $_SESSION['level'] == '3') : ?>
            <?php foreach ($data_bylogin as $akun) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td>Password Ter-Enkripsi</td>
                    <td width="135" class="text-center">
                       <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>

                
  </tbody>
</table>
  </div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="POST">
            <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control mb-2" id="nama" name="nama" placeholder="Nama..." required>
          </div>
          <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control mb-2" id="username" name="username" placeholder="Username..." required>
          </div>
          <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control mb-2" id="email" name="email" placeholder="Email..." required>
          </div>
         <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control mb-2" id="password" name="password" placeholder="Password..." required>
          </div>

          <div class="mb-3">
          <label for="level" class="form-label">Level</label>
            <select class="form-select" name="level" id="level" required>
                <option value="">Pilih Level</option>
                <option value="1">Admin</option>
                <option value="2">Operator Barang</option>
                <option value="3">Operator Mahasiswa</option>
                
            </select>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembaki</button>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal Hapus -->
<?php foreach ($data_akun as $akun) : ?>
<div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus Akun</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Apakah anda yakin ingin menghapus akun <b><?= $akun['nama']; ?></b> ?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
        <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Ubah -->
<?php foreach ($data_akun as $akun) : ?>
<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <div class="modal-body">
    <form action="" method="POST">
        <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control mb-2" id="nama" name="nama" value="<?= $akun['nama']; ?>" placeholder="Nama..." required>
        </div>

          <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control mb-2" id="username" name="username" value="<?= $akun['username']; ?>" placeholder="Username..." required>
          </div>

          <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control mb-2" id="email" name="email" value="<?= $akun['email']; ?>" placeholder="Email..." required>
          </div>

         <div class="mb-3">
          <label for="password" class="form-label">Password<small>Masukan Password Baru/Lama</small></label>
          <input type="password" class="form-control mb-2" id="password" name="password" value="<?= $akun['password']; ?>" placeholder="Password..." required>
          </div>


          <?php if ($_SESSION['level'] == '1') : ?>
          <div class="mb-3">
          <label for="level" class="form-label">Level</label>
            <select class="form-select" name="level" id="level" value="<?= $akun['level']; ?>" required>
                <option value="">Pilih Level</option>
                <option value="1" <?= $akun['level'] == '1' ? 'selected' : '' ?>>Admin</option>
                <option value="2" <?= $akun['level'] == '2' ? 'selected' : '' ?>>Operator Barang</option>
                <option value="3" <?= $akun['level'] == '3' ? 'selected' : '' ?>>Operator Mahasiswa</option>
            </select>
        </div>
        <?php else : ?>
          <input type="hidden" name="level" value="<?= $akun['level']; ?>">
        <?php endif; ?>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembaki</button>
        <button type="submit" name="ubah" class="btn btn-primary">Simpan</button>
        
      </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>
   <?php include "layout/footer.php"; ?>