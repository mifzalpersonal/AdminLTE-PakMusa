<?php
include "layout/header.php";
include "database.php";
$result = mysqli_query($db, "SELECT * FROM mata_kuliah");
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<div class="card">
<div class="card-header">
<h3 class="card-title">Data Mata Kuliah</h3>
<a href="tambah_mk.php" class="btn btn-primary btn-sm float-right">
Tambah Mata Kuliah
</a>
</div>

<div class="card-body">
<table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>Nama MK</th>
<th>Hari</th>
<th>Jam</th>
<th>Pertemuan</th>
<th>UKT</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($mk = mysqli_fetch_assoc($result)) : ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $mk['nama_mk']; ?></td>
<td><?= $mk['hari']; ?></td>
<td><?= $mk['jam_mulai']; ?> - <?= $mk['jam_selesai']; ?></td>
<td><?= $mk['pertemuan_per_minggu']; ?>x</td>
<td>Rp <?= number_format($mk['ukt'],0,',','.'); ?></td>
<td>
<a href="edit_mk.php?id=<?= $mk['id']; ?>" class="btn btn-success btn-sm">Edit</a>
<a href="hapus_mk.php?id=<?= $mk['id']; ?>" 
   onclick="return confirm('Yakin hapus?')" 
   class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>
</div>
</section>
</div>

<?php include "layout/footer.php"; ?>