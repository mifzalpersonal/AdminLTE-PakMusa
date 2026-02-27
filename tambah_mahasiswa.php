<?php
include "layout/header.php";
include "database.php";

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];

    mysqli_query($db, "INSERT INTO mahasiswa 
        VALUES (NULL,'$nama','$nim','$jurusan','$email',NOW())");

    echo "<script>
    alert('Berhasil tambah!');
    document.location='mahasiswa.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Tambah Mahasiswa</h3>

<form method="POST">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
<input type="text" name="nim" class="form-control mb-2" placeholder="NIM" required>
<input type="text" name="jurusan" class="form-control mb-2" placeholder="Jurusan" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>