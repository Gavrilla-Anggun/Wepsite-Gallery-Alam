<?php
include "../koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $koneksi->query("DELETE FROM pesan WHERE id = '$id'");
}

header("Location: index.php#messages-tab");
exit;