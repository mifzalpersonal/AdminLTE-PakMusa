<?php
include "layout/header.php";
include "database.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM barang WHERE id=$id"));

if(isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    mysqli_query($db, "UPDATE barang 
        SET nama='$nama', jumlah='$jumlah', harga='$harga'
        WHERE id=$id");

    echo "<script>
        alert('Data berhasil diupdate!');
        document.location='barang.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Edit Data Barang</h3>

<form method="POST">
  <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Jumlah</label>
    <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" value="<?= $data['harga']; ?>" class="form-control" required>
  </div>

  <button type="submit" name="update" class="btn btn-success mt-3">Update</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>