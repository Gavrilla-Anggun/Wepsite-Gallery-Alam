<?php
include "../koneksi.php";

$id = $_GET['id'];
$gambar = $koneksi->query("SELECT gambar FROM gallery WHERE id=$id")->fetch_assoc()['gambar'];

// Hapus file gambar
if (file_exists("../img/" . $gambar)) {
    unlink("../img/" . $gambar);
}

// Hapus dari database
$koneksi->query("DELETE FROM gallery WHERE id=$id");

header("Location: index.php");
?>