<?php
session_start();

$title = 'Tambah Mahasiswa';

require_once __DIR__ . '/config/controller.php';
include 'layout/header.php';


if (isset($_POST['submit'])) {

    if (create_mahasiswa($_POST) > 0) {

        echo "
        <script>
        alert('Data mahasiswa berhasil ditambahkan');
        document.location.href='mahasiswa.php';
        </script>";

    } else {

        echo "
        <script>
        alert('Data mahasiswa gagal ditambahkan');
        document.location.href='mahasiswa.php';
        </script>";

    }

}

?>


<div class="container mt-5">

<h1>Tambah Mahasiswa</h1>
<hr>


<form action="" method="post" enctype="multipart/form-data">


<div class="mb-3">

<label class="form-label">
Nama Mahasiswa
</label>

<input type="text"
class="form-control"
name="nama"
placeholder="Nama Mahasiswa..."
required>

</div>



<div class="row">


<div class="col-md-6 mb-3">

<label class="form-label">
Program Studi
</label>

<select name="prodi" class="form-control" required>

<option value="">
-- pilih prodi --
</option>

<option value="Teknik Informatika">
Teknik Informatika
</option>

<option value="Teknik Mesin">
Teknik Mesin
</option>

<option value="Teknik Listrik">
Teknik Listrik
</option>

</select>

</div>



<div class="col-md-6 mb-3">

<label class="form-label">
Jenis Kelamin
</label>

<select name="jk" class="form-control" required>

<option value="">
-- pilih jenis kelamin --
</option>

<option value="laki-laki">
Laki-laki
</option>

<option value="perempuan">
Perempuan
</option>

</select>

</div>


</div>




<div class="mb-3">

<label class="form-label">
Telepon
</label>

<input type="number"
class="form-control"
name="telepon"
placeholder="Telepon..."
required>

</div>




<div class="mb-3">

<label class="form-label">
Alamat
</label>

<textarea 
name="alamat"
id="alamat"
class="form-control"></textarea>

</div>




<div class="mb-3">

<label class="form-label">
Email
</label>

<input type="email"
class="form-control"
name="email"
placeholder="Email..."
required>

</div>




<div class="mb-3">

<label class="form-label">
Foto
</label>


<input type="file"
id="foto"
name="foto"
class="form-control"
accept="image/*"
onchange="previewImg()">



<img src=""
class="img-thumbnail img-preview mt-2"
width="150">


</div>




<button type="submit"
name="submit"
class="btn btn-primary float-end">

Tambah

</button>


</form>

</div>




<script>

function previewImg(){

    const foto = document.getElementById('foto');
    const imgPreview = document.querySelector('.img-preview');

    const fileFoto = new FileReader();

    fileFoto.readAsDataURL(foto.files[0]);

    fileFoto.onload = function(e){

        imgPreview.src = e.target.result;

    }

}

</script>



<?php include 'layout/footer.php'; ?>