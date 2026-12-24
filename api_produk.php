<?php
include 'koneksi.php';

header('Content-type: application/json');

$query = mysqli_query($conn, "select * FROM coffeshop ORDER BY id DESC");
$data = mysqli_fetch_all($query,MYSQLI_ASSOC);

echo json_encode($data);