<?php

require_once 'app.php';


// =======================
// FUNCTION SELECT
// =======================

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}



// =======================
// BARANG
// =======================


// tambah barang
function create_barang($post)
{
    global $db;

    $nama    = $post['nama'];
    $jumlah  = $post['jumlah'];
    $harga   = $post['harga'];
    $barcode = rand(100000, 999999);


    $query = "INSERT INTO barang
    (nama, jumlah, harga, barcode, tanggal)
    VALUES
    ('$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";


    mysqli_query($db, $query) or die(mysqli_error($db));


    return mysqli_affected_rows($db);
}



// ubah barang
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama      = $post['nama'];
    $jumlah    = $post['jumlah'];
    $harga     = $post['harga'];


    $query = "UPDATE barang SET
    nama='$nama',
    jumlah='$jumlah',
    harga='$harga'
    WHERE id_barang=$id_barang";


    mysqli_query($db, $query);


    return mysqli_affected_rows($db);
}



// hapus barang
function delete_barang($id_barang)
{
    global $db;


    mysqli_query($db,
        "DELETE FROM barang WHERE id_barang=$id_barang"
    );


    return mysqli_affected_rows($db);
}

// =======================
// MAHASISWA
// =======================


// upload foto
function upload_file()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];


    if ($error === 4) {
        return 'default.png';
    }


    $ekstensiValid = ['jpg', 'jpeg', 'png'];

    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));


    if (!in_array($ekstensi, $ekstensiValid)) {

        echo "
        <script>
        alert('Format foto tidak sesuai!');
        </script>";

        return false;
    }


    if ($ukuranFile > 2000000) {

        echo "
        <script>
        alert('Ukuran foto maksimal 2MB!');
        </script>";

        return false;
    }


    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensi;


    move_uploaded_file(
    $tmpName,
    __DIR__ . '/../assets/img/' . $namaFileBaru
);

    return $namaFileBaru;

}

// tambah mahasiswa
function create_mahasiswa($post)
{
    global $db;


    $nama = $post['nama'];
    $prodi = $post['prodi'];
    $jk = $post['jk'];
    $telepon = $post['telepon'];
    $alamat = $post['alamat'];
    $email = $post['email'];


    $foto = upload_file();


    if (!$foto) {
        return false;
    }


    $query = "INSERT INTO mahasiswa
    (nama, prodi, jk, telepon, alamat, email, foto)

    VALUES

    ('$nama',
    '$prodi',
    '$jk',
    '$telepon',
    '$alamat',
    '$email',
    '$foto')";


    mysqli_query($db, $query)
    or die(mysqli_error($db));


    return mysqli_affected_rows($db);

}



// ubah mahasiswa
function update_mahasiswa($post)
{
    global $db;


    $id_mahasiswa = $post['id_mahasiswa'];

    $nama = $post['nama'];
    $prodi = $post['prodi'];
    $jk = $post['jk'];
    $telepon = $post['telepon'];
    $alamat = $post['alamat'];
    $email = $post['email'];
    $fotoLama = $post['fotoLama'];



    if ($_FILES['foto']['error'] == 4) {

        $foto = $fotoLama;

    } else {

        $foto = upload_file();

    }



    $query = "UPDATE mahasiswa SET

    nama='$nama',
    prodi='$prodi',
    jk='$jk',
    telepon='$telepon',
    alamat='$alamat',
    email='$email',
    foto='$foto'

    WHERE id_mahasiswa=$id_mahasiswa";



    mysqli_query($db, $query)
    or die(mysqli_error($db));


    return mysqli_affected_rows($db);

}



// hapus mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;


    mysqli_query($db,

        "DELETE FROM mahasiswa WHERE id_mahasiswa=$id_mahasiswa"

    );


    return mysqli_affected_rows($db);

}


// =======================
// AKUN
// =======================


// tambah akun
function create_akun($post)
{
    global $db;


    $nama = $post['nama'];
    $username = $post['username'];
    $email = $post['email'];
    $password = password_hash($post['password'], PASSWORD_DEFAULT);
    $level = $post['level'];


    $query = "INSERT INTO akun
    (nama, username, email, password, level)
    VALUES
    ('$nama', '$username', '$email', '$password', '$level')";


    mysqli_query($db, $query) or die(mysqli_error($db));


    return mysqli_affected_rows($db);
}



// hapus akun
function delete_akun($id_akun)
{
    global $db;


    mysqli_query($db,
        "DELETE FROM akun WHERE id_akun=$id_akun"
    );


    return mysqli_affected_rows($db);
}



// ubah akun
function update_akun($post)
{
    global $db;


    $id_akun = $post['id_akun'];
    $nama = $post['nama'];
    $username = $post['username'];
    $email = $post['email'];
    $password = $post['password'];
    $level = $post['level'];


    $query = "UPDATE akun SET
    nama='$nama',
    username='$username',
    email='$email',
    password='$password',
    level='$level'
    WHERE id_akun=$id_akun";


    mysqli_query($db, $query);


    return mysqli_affected_rows($db);
}