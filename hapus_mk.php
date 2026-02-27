<?php
include "database.php";

$id = $_GET['id'];
mysqli_query($db, "DELETE FROM mata_kuliah WHERE id=$id");

echo "<script>
alert('Berhasil dihapus!');
document.location='mata_kuliah.php';
</script>";