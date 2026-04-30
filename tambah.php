<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO jadwal_bel (nama_kegiatan, jam) VALUES ('$_POST[nama]','$_POST[jam]')");
    header("Location: dashboard.php");
}
?>

<form method="POST">
<input name="nama" placeholder="Kegiatan">
<input type="time" name="jam">
<button name="simpan">Simpan</button>
</form>