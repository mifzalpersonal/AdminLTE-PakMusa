<?php
include "layout/header.php";
include "database.php";

function query($query) {
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

$data_barang = query("SELECT * FROM barang");
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Data Barang</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Tabel Barang</h3>
        </div>

        <div class="card-body">
            <a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>
            
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Tanggal</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach($data_barang as $barang): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $barang['nama']; ?></td>
                <td><?= $barang['jumlah']; ?></td>
                <td>Rp <?= number_format($barang['harga'],0,',','.'); ?></td>
                <td><?= date("d/m/Y H:i:s", strtotime($barang['tanggal'])); ?></td>
                <td width="20%">
                <a href="edit.php?id=<?= $barang['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $barang['id']; ?>" 
                onclick="return confirm('Yakin hapus data?')" 
                class="btn btn-danger btn-sm">Hapus</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </section>
</div>

<?php include "layout/footer.php"; ?>