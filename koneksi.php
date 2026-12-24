<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "landing_olivia";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn){
    die("koneksi database gagal: " .mysqli_connect_error());
}