<?php
$conn = mysqli_connect("localhost","root","","bel_sekolah");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>