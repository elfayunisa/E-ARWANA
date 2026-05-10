<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* CEK LOGIN */
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../../login.php");
    exit;
}

/* HANYA ADMIN BOLEH AKSES */
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='card'><h3>Akses ditolak.</h3></div>";
    exit;
}

/* ======================
   PROSES SIMPAN
====================== */
if (isset($_POST['simpan'])) {

    $nomor_surat   = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal_surat = $_POST['tanggal_surat'];
    $tujuan        = mysqli_real_escape_string($conn, $_POST['tujuan']);
    $perihal       = mysqli_real_escape_string($conn, $_POST['perihal']);

    $file_name = "";

    if (!empty($_FILES['file_surat']['name'])) {

        if ($_FILES['file_surat']['error'] !== 0) {
            echo "<script>alert('Upload gagal');</script>";
            exit;
        }

        $file_tmp  = $_FILES['file_surat']['tmp_name'];
        $file_size = $_FILES['file_surat']['size'];
        $file_ext  = strtolower(pathinfo($_FILES['file_surat']['name'], PATHINFO_EXTENSION));

        if ($file_ext !== "pdf") {
            echo "<script>alert('File harus PDF');</script>";
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2MB');</script>";
            exit;
        }

        $safe_name = preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['file_surat']['name']);
        $file_name = time() . "_" . $safe_name;

        move_uploaded_file(
            $file_tmp,
            $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $file_name
        );
    }

    mysqli_query($conn, "
        INSERT INTO surat_keluar 
        (nomor_surat, tanggal_surat, tujuan, perihal, file_surat)
        VALUES 
        ('$nomor_surat', '$tanggal_surat', '$tujuan', '$perihal', '$file_name')
    ");

    echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='admin.php?page=surat_keluar';
          </script>";
}
?>

<div class="page-header">
    <h3>Tambah Surat Keluar</h3>
</div>

<div class="card">
<form method="POST" enctype="multipart/form-data">

    <label>Nomor Surat</label>
    <input type="text" name="nomor_surat" required>

    <label>Tanggal Surat</label>
    <input type="date" name="tanggal_surat" required>

    <label>Tujuan</label>
    <input type="text" name="tujuan" required>

    <label>Perihal</label>
    <textarea name="perihal" required></textarea>

    <label>File Surat (PDF, max 2MB)</label>
    <input type="file" name="file_surat" accept=".pdf">
    <small>Kosongkan jika tidak ingin mengunggah file.</small>

    <br>
    <button type="submit" name="simpan" class="btn btn-primary">
        Simpan
    </button>

</form>
</div>