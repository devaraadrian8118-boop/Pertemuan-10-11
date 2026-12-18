<?php
/*
NIM : 252520015
Nama Lengkap : Raden Adrian Devara ILP
Kelas : TI B
*/
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$user = "root";   // user bawaan Laragon
$pass = "";       // password bawaan Laragon kosong
$db   = "db_praktikum";
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
