<?php
/*
NIM : 252520015
Nama Lengkap : Raden Adrian Devara ILP
Kelas : TI B
*/
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tampil.php"); exit;
}
$id       = (int) $_POST["id"];
$nim      = trim($_POST["nim"]);
$nama     = trim($_POST["nama"]);
$jurusan  = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];
$tgl      = trim($_POST["tanggal_lahir"]);
$tgl      = ($tgl === "") ? null : $tgl;

if ($id == 0 || $nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0) {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}
$sql  = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, angkatan = ?,
         tanggal_lahir = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssisi", $nim, $nama, $jurusan, $angkatan, $tgl, $id);

try {
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) == 0) {
        header("Location: tampil.php?status=tetap"); exit;
    }
    header("Location: tampil.php?status=diubah"); exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { echo "NIM sudah dipakai mahasiswa lain."; }
    else { echo "Gagal mengubah data."; }
    echo " <a href='form_ubah.php?id=$id'>Kembali</a>";
}
?>
