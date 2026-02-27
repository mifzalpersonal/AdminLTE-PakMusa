<?php
include "database.php";

$id = $_GET['id'];
mysqli_query($db, "DELETE FROM mahasiswa WHERE id=$id");

echo "<script>
alert('Berhasil dihapus!');
document.location='mahasiswa.php';
</script>";