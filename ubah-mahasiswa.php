<?php
session_start();
$title = 'Ubah Mahasiswa';

require_once __DIR__ . '/config/controller.php';
include 'layout/header.php';


if (isset($_POST['submit'])) {

    if (update_mahasiswa($_POST) > 0) {

        echo "
        <script>
            alert('Data mahasiswa berhasil diUbahkan');
            document.location.href='mahasiswa.php';
        </script>";

    } else {

        echo "
        <script>
            alert('Data mahasiswa gagal diUbahkan');
            document.location.href='mahasiswa.php';
        </script>";

    }

}

// amibl id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// query ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

?>

<div class="container mt-5">

    <h1>Ubah Mahasiswa</h1>
    <hr>


    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">


        <div class="mb-3">
            <label class="form-label">Nama Mahasiswa</label>

            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..."  required value="<?= $mahasiswa['nama']; ?>">
        </div>



        <div class="row">

            <div class="col-md-6 mb-3">

                <label for="form-label"> Program Studi</label>

                <select name="prodi" id="prodi" class="form-control" required>

                    <?php $prodi = $mahasiswa['prodi']; ?>

                    <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika </option>
                    <option value="Teknik Mesin" <?= $prodi == 'Teknik Mesin' ? 'selected' : null ?>>Teknik Mesin </option>
                    <option value="Teknik Listrik" <?= $prodi == 'Teknik Listrik' ? 'selected' : null ?>>Teknik Listrik </option>

                   
                </select>

            </div>



            <div class="col-md-6 mb-3">
                <label for="jk" class="form-label"> Jenis Kelamin</label>

                <select name="jk" id="jk" class="form-control" required>

                    <?php $jk = $mahasiswa['jk']; ?>

                    <option value="Laki-Laki" <?= $jk == 'Laki-Laki' ? 'selected' : null ?>>Laki-Laki </option>
                    <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
                </select>
            </div>
        </div>




         <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>

            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon..."  required value="<?= $mahasiswa['telepon']; ?>">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>

            <textarea name="alamat" id="alamat"><?= $mahasiswa['alamat']; ?></textarea> 
</div>

         <div class="mb-3">
            <label for="email" class="form-label">Email</label>

            <input type="email" class="form-control" id="email" name="email" placeholder="email..."  required value="<?= $mahasiswa['email']; ?>">
        </div>


        <div class="mb-3">
            <label for="foto class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" accept="image/*">
            <p>
                <small>Gambar Sebelumnya</small>
</p>
<img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="" class="img-thumbnail img-preview mt-2"
 width="100px">
        </div>




        <button type="submit"
                name="submit"
                class="btn btn-primary float-end">

            <i class="fas fa-plus"></i>
            Ubah

        </button>


    </form>


</div>


<?php include 'layout/footer.php'; ?>