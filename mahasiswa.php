<?php
include "layout/header.php";
include "database.php";

$result = mysqli_query($db, "SELECT * FROM mahasiswa");
?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<div class="card">
<div class="card-header">
<h3 class="card-title">Data Mahasiswa</h3>
<a href="tambah_mahasiswa.php" class="btn btn-primary btn-sm float-right">
Tambah Mahasiswa
</a>
</div>

<div class="card-body">
<table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Jurusan</th>
<th>Email</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($mhs = mysqli_fetch_assoc($result)) : ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $mhs['nama']; ?></td>
<td><?= $mhs['nim']; ?></td>
<td><?= $mhs['jurusan']; ?></td>
<td><?= $mhs['email']; ?></td>
<td>
<a href="edit_mahasiswa.php?id=<?= $mhs['id']; ?>" class="btn btn-success btn-sm">Edit</a>
<a href="hapus_mahasiswa.php?id=<?= $mhs['id']; ?>" 
   onclick="return confirm('Yakin?')" 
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