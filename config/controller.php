<?php


function select ($query)
    
    {
        global $db;
        $result = mysqli_query($db, $query);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
   
function create_barang($data)
{
    global $db;

    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    $barcode = rand(1000000, 999999);

    $query = "INSERT INTO barang VALUES (null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}   

function update_barang($data)
{
    global $db;

    $id_barang = $_POST['id_barang'];
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function delete_barang($id_barang)
{
    global $db;


    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

     mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function create_mahasiswa($data)
{
    global $db;

    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $jk = $_POST['jk'];
    $telepon = $_POST['telephone'];
    $alamat = $_POST['alamat']; 
    $email = $_POST['email'];
    $foto = upload_file();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO mahasiswa VALUES (null, '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}   

function upload_file()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    if ($error === 4) {
        echo "<script>
                alert('Pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

  
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
              </script>";
        return false;
    }

  
    if ($ukuranFile > 20040000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'aset/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    $foto = select("SELECT foto FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0]['foto'];
    if (file_exists('aset/img/' . $foto)) {
        unlink('aset/img/' . $foto);
    }


    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

     mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function update_mahasiswa($data)
{
    global $db;

    $id_mahasiswa = $_POST['id_mahasiswa'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $jk = $_POST['jk'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $fotolama = $_POST['fotoLama'];

    if ($_FILES['foto']['error'] === 4) {
        $foto = $fotolama;
    } else {
        $foto = upload_file();
    }

    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telephone = '$telephone', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function create_akun($data)
{
    global $db;

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = $_POST['level'];

    $query = "INSERT INTO akun VALUES (null, '$nama', '$username', '$email', '$password', '$level')";

    $result = mysqli_query($db, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($db));
    }

    return mysqli_affected_rows($db);
}

function delete_akun($id_akun)
{
    global $db;

    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

     mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
function update_akun($data)
{
    global $db;
    
    $id_akun = $_POST['id_akun'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $level = $_POST['level'];

    // Ambil password lama
    $data_lama = select("SELECT password FROM akun WHERE id_akun = $id_akun")[0];
    $password_lama = $data_lama['password'];

    // Kalau input password sama dengan value lama (user tidak mengetik ulang), pakai yang lama
    // Kalau beda (user mengetik password baru), hash yang baru
    if ($_POST['password'] === $password_lama) {
        $password = $password_lama;
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";

    $result = mysqli_query($db, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($db));
    }

    return mysqli_affected_rows($db);
}