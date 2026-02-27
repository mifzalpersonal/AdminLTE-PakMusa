<?php
include "layout/header.php";
include "database.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($db, 
    "SELECT * FROM mahasiswa WHERE id=$id"));

if(isset($_POST['update'])) {
    mysqli_query($db, "UPDATE mahasiswa SET
        nama='$_POST[nama]',
        nim='$_POST[nim]',
        jurusan='$_POST[jurusan]',
        email='$_POST[email]'
        WHERE id=$id");

    echo "<script>
    alert('Berhasil update!');
    document.location='mahasiswa.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Edit Mahasiswa</h3>

<form method="POST">
<input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control mb-2">
<input type="text" name="nim" value="<?= $data['nim']; ?>" class="form-control mb-2">
<input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" class="form-control mb-2">
<input type="email" name="email" value="<?= $data['email']; ?>" class="form-control mb-2">
<button type="submit" name="update" class="btn btn-success">Update</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>