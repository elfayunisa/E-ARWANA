<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* ======================
   PROTEKSI LOGIN
====================== */
if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

/* ======================
   PROTEKSI ROLE (ADMIN SAJA)
====================== */
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../admin.php?page=surat_masuk");
    exit;
}

/* ======================
   VALIDASI ID
====================== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../../admin.php?page=surat_masuk");
    exit;
}

$id = (int) $_GET['id'];

/* ======================
   CEK DATA ADA ATAU TIDAK
====================== */
$query = mysqli_query($conn, "SELECT file_surat FROM surat_masuk WHERE id=$id");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: ../../admin.php?page=surat_masuk");
    exit;
}

$file_name = $data['file_surat'];

/* ======================
   HAPUS FILE FISIK
====================== */
if (!empty($file_name)) {

    $file_path = $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $file_name;

    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

/* ======================
   HAPUS DATA DATABASE
====================== */
$delete = mysqli_query($conn, "DELETE FROM surat_masuk WHERE id=$id");

if ($delete) {
    header("Location: ../../admin.php?page=surat_masuk");
    exit;
} else {
    echo "<script>alert('Gagal menghapus data!');</script>";
}
?>