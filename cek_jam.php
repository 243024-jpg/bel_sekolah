<?php
include 'koneksi.php';

$q = mysqli_query($conn, "SELECT * FROM jadwal_bel");
$data = [];

while($r = mysqli_fetch_assoc($q)){
    $data[] = $r;
}

echo json_encode($data);
?>