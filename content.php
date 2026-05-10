<?php
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'dashboard':
        include 'modul/dashboard.php';
        break;

    /* =====================
       SURAT MASUK
    ===================== */
    case 'surat_masuk':
        include 'modul/surat_masuk/tampil.php';
        break;

    case 'tambah_surat_masuk':
        include 'modul/surat_masuk/tambah.php';
        break;

    case 'edit_surat':
        include 'modul/surat_masuk/edit.php';
        break;

    case 'hapus_surat':
        include 'modul/surat_masuk/hapus.php';
        break;

    /* =====================
       SURAT KELUAR
    ===================== */
    case 'surat_keluar':
        include 'modul/surat_keluar/tampil.php';
        break;

    case 'tambah_surat_keluar':
        include 'modul/surat_keluar/tambah.php';
        break;

    case 'edit_surat_keluar':
        include 'modul/surat_keluar/edit.php';
        break;

    case 'hapus_surat_keluar':
        include 'modul/surat_keluar/hapus.php';
        break;

    default:
        include 'modul/dashboard.php';
        break;
}
?>