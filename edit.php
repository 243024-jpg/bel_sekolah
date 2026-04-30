<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jadwal_bel WHERE id=$id"));

if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE jadwal_bel SET nama_kegiatan='$_POST[nama]', jam='$_POST[jam]' WHERE id=$id");
    header("Location: dashboard.php");
}
?>

<form method="POST">
<input name="nama" value="<?= $data['nama_kegiatan'] ?>">
<input type="time" name="jam" value="<?= $data['jam'] ?>">
<button name="update">Update</button>
</form>