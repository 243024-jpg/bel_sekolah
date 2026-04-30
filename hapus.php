<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM jadwal_bel WHERE id=$id");

header("Location: dashboard.php");
?>