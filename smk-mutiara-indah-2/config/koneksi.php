<?php
$host = "HOST_DATABASE_DARI_HOSTING";
$user = "USERNAME_DATABASE_DARI_HOSTING";
$pass = "PASSWORD_DATABASE_DARI_HOSTING";
$db   = "NAMA_DATABASE_DARI_HOSTING";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
