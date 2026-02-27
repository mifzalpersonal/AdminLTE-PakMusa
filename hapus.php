<?php
include "database.php";

$id = $_GET['id'];

mysqli_query($db, "DELETE FROM barang WHERE id=$id");

echo "<script>
    alert('Data berhasil dihapus!');
    document.location='barang.php';
</script>";