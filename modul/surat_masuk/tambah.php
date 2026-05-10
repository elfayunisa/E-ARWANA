<?php
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* ======================
   PROSES SIMPAN
====================== */
if (isset($_POST['simpan'])) {

    $nomor    = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal  = $_POST['tanggal_surat'];
    $pengirim = mysqli_real_escape_string($conn, $_POST['pengirim']);
    $perihal  = mysqli_real_escape_string($conn, $_POST['perihal']);

    $file_name = "";

    if (!empty($_FILES['file_surat']['name'])) {

        if ($_FILES['file_surat']['error'] === 0) {

            $ext = strtolower(pathinfo($_FILES['file_surat']['name'], PATHINFO_EXTENSION));

            if ($ext === "pdf" && $_FILES['file_surat']['size'] <= 2 * 1024 * 1024) {

                $new_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['file_surat']['name']);
                $upload_path = $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $new_name;

                if (move_uploaded_file($_FILES['file_surat']['tmp_name'], $upload_path)) {
                    $file_name = $new_name;
                }
            }
        }
    }

    $insert = mysqli_query($conn, "
        INSERT INTO surat_masuk 
        (nomor_surat, tanggal_surat, pengirim, perihal, file_surat)
        VALUES
        ('$nomor', '$tanggal', '$pengirim', '$perihal', '$file_name')
    ");

    if ($insert) {
        header("Location: admin.php?page=surat_masuk");
        exit;
    }
}
?>

<h2>Tambah Surat Masuk</h2>
<br>

<div class="card">
<form method="POST" enctype="multipart/form-data">

    <div style="margin-bottom:15px;">
        <label>Nomor Surat</label><br>
        <input type="text" name="nomor_surat" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Tanggal Surat</label><br>
        <input type="date" name="tanggal_surat" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Pengirim</label><br>
        <input type="text" name="pengirim" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Perihal</label><br>
        <textarea name="perihal" required style="width:100%; padding:8px; height:80px;"></textarea>
    </div>

    <div style="margin-bottom:20px;">
        <label>File Surat (PDF, max 2MB)</label><br>
        <input type="file" name="file_surat" accept=".pdf">
    </div>

    <button type="submit" name="simpan" class="btn-primary">Simpan</button>

</form>
</div>