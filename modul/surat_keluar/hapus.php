<?php
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "<h3>Akses ditolak.</h3>";
    exit;
}

$id = $_GET['id'] ?? 0;

mysqli_query($conn, "DELETE FROM surat_keluar WHERE id='$id'");

echo "<script>
        alert('Data berhasil dihapus');
        window.location='admin.php?page=surat_keluar';
      </script>";