<?php
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* CEK LOGIN */
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../../login.php");
    exit;
}

/* HANYA ADMIN */
if ($_SESSION['role'] !== 'admin') {
    echo "<h3>Akses ditolak.</h3>";
    exit;
}

$id = $_GET['id'] ?? 0;

$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM surat_keluar WHERE id='$id'
"));

if (!$data) {
    echo "<h3>Data tidak ditemukan.</h3>";
    exit;
}

if (isset($_POST['update'])) {

    $nomor_surat   = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal_surat = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);
    $tujuan        = mysqli_real_escape_string($conn, $_POST['tujuan']);
    $perihal       = mysqli_real_escape_string($conn, $_POST['perihal']);

    mysqli_query($conn, "
        UPDATE surat_keluar SET
            nomor_surat='$nomor_surat',
            tanggal_surat='$tanggal_surat',
            tujuan='$tujuan',
            perihal='$perihal'
        WHERE id='$id'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='admin.php?page=surat_keluar';
          </script>";
}
?>

<h3>Edit Surat Keluar</h3>

<form method="POST">

    <label>Nomor Surat</label><br>
    <input type="text" name="nomor_surat"
           value="<?php echo htmlspecialchars($data['nomor_surat']); ?>" required><br><br>

    <label>Tanggal Surat</label><br>
    <input type="date" name="tanggal_surat"
           value="<?php echo htmlspecialchars($data['tanggal_surat']); ?>" required><br><br>

    <label>Tujuan</label><br>
    <input type="text" name="tujuan"
           value="<?php echo htmlspecialchars($data['tujuan']); ?>" required><br><br>

    <label>Perihal</label><br>
    <textarea name="perihal" required><?php echo htmlspecialchars($data['perihal']); ?></textarea><br><br>

    <button type="submit" name="update" class="btn-primary">Update</button>

</form>