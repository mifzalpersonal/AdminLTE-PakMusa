<?php
include "layout/header.php";
include "database.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($db,
"SELECT * FROM mata_kuliah WHERE id=$id"));

if(isset($_POST['update'])) {
    mysqli_query($db, "UPDATE mata_kuliah SET
    nama_mk='$_POST[nama_mk]',
    hari='$_POST[hari]',
    jam_mulai='$_POST[jam_mulai]',
    jam_selesai='$_POST[jam_selesai]',
    pertemuan_per_minggu='$_POST[pertemuan]',
    ukt='$_POST[ukt]'
    WHERE id=$id");

    echo "<script>
    alert('Berhasil update!');
    document.location='mata_kuliah.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Edit Mata Kuliah</h3>

<form method="POST">
<input type="text" name="nama_mk" value="<?= $data['nama_mk']; ?>" class="form-control mb-2">

<select name="hari" class="form-control mb-2">
<option <?= $data['hari']=='Senin'?'selected':''; ?>>Senin</option>
<option <?= $data['hari']=='Selasa'?'selected':''; ?>>Selasa</option>
<option <?= $data['hari']=='Rabu'?'selected':''; ?>>Rabu</option>
<option <?= $data['hari']=='Kamis'?'selected':''; ?>>Kamis</option>
<option <?= $data['hari']=='Jumat'?'selected':''; ?>>Jumat</option>
</select>

<input type="time" name="jam_mulai" value="<?= $data['jam_mulai']; ?>" class="form-control mb-2">
<input type="time" name="jam_selesai" value="<?= $data['jam_selesai']; ?>" class="form-control mb-2">
<input type="number" name="pertemuan" value="<?= $data['pertemuan_per_minggu']; ?>" class="form-control mb-2">
<input type="number" name="ukt" value="<?= $data['ukt']; ?>" class="form-control mb-2">

<button type="submit" name="update" class="btn btn-success">Update</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>