<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login'])) header("Location: login.php");

$data = mysqli_query($conn, "SELECT * FROM jadwal_bel");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{font-family:sans-serif;background:#020617;color:white}
table{width:80%;margin:auto;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #334155}
a{color:#38bdf8}
.container{width:80%;margin:auto}
</style>
</head>
<body>

<div class="container">
<h2>Jadwal Bel Sekolah</h2>
<a href="tambah.php">+ Tambah Jadwal</a>

<table>
<tr><th>No</th><th>Kegiatan</th><th>Jam</th><th>Aksi</th></tr>
<?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama_kegiatan'] ?></td>
<td><?= $row['jam'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
<a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<audio id="bel" src="bel.mp3"></audio>

<script>
setInterval(() => {
    let now = new Date();
    let current = now.toTimeString().slice(0,8);

    fetch('cek_jam.php')
    .then(res => res.json())
    .then(data => {
        data.forEach(j => {
            if(j.jam === current){
                document.getElementById('bel').play();
                alert('Waktu: ' + j.nama_kegiatan);
            }
        });
    });
}, 1000);
</script>

</body>
</html>