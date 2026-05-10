<?php
session_start();

/* ======================
   SESSION SECURITY
====================== */

// Cegah akses tanpa login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Session timeout (15 menit)
$timeout = 900; // 900 detik = 15 menit

if (isset($_SESSION['last_activity']) && 
    (time() - $_SESSION['last_activity']) > $timeout) {

    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}

$_SESSION['last_activity'] = time();

/* ======================
   ANTI BACK BUTTON CACHE
====================== */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* ======================
   KONEKSI DATABASE
====================== */
include "config/koneksi.php";

/* ======================
   LOAD TEMPLATE
====================== */
include "template/header.php";
include "template/sidebar.php";

/* ======================
   LOAD CONTENT DINAMIS
====================== */
include "content.php";

include "template/footer.php";
?>