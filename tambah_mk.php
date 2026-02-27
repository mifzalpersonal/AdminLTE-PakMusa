<?php
include "layout/header.php";
include "database.php";

if(isset($_POST['simpan'])) {
    mysqli_query($db, "INSERT INTO mata_kuliah 
    VALUES (NULL,
    '$_POST[nama_mk]',
    '$_POST[hari]',
    '$_POST[jam_mulai]',
    '$_POST[jam_selesai]',
    '$_POST[pertemuan]',
    '$_POST[ukt]',
    NOW())");

    echo "<script>
    alert('Berhasil tambah!');
    document.location='mata_kuliah.php';
    </script>";
}
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="card p-4">

<h3>Tambah Mata Kuliah</h3>

<form method="POST">
<input type="text" name="nama_mk" class="form-control mb-2" placeholder="Nama MK" required>

<select name="hari" class="form-control mb-2">
<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
</select>

<label>Jam Mulai</label>
<input type="time" name="jam_mulai" class="form-control mb-2" required>

<label>Jam Selesai</label>
<input type="time" name="jam_selesai" class="form-control mb-2" required>

<input type="number" name="pertemuan" class="form-control mb-2" placeholder="Pertemuan per Minggu" required>

<input type="number" name="ukt" class="form-control mb-2" placeholder="UKT" required>

<button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
</form>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>