<?php
include "layout/header.php";
include "database.php";

if(isset($_POST['tambah'])) {
    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    mysqli_query($db, "INSERT INTO barang VALUES (NULL, '$nama', '$jumlah', '$harga', NOW())");

    echo "<script>
        alert('Data berhasil ditambah!');
        document.location='barang.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Tambah Data Barang</h3>

<form method="POST">
  <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Jumlah</label>
    <input type="number" name="jumlah" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" required>
  </div>

  <button type="submit" name="tambah" class="btn btn-primary mt-3">Simpan</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>