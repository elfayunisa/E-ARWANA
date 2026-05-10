<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* ======================
   PROTEKSI LOGIN
====================== */
if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

/* ======================
   PROTEKSI ROLE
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
   AMBIL DATA LAMA
====================== */
$data_query = mysqli_query($conn, "SELECT * FROM surat_masuk WHERE id=$id");
$data = mysqli_fetch_assoc($data_query);

if (!$data) {
    header("Location: ../../admin.php?page=surat_masuk");
    exit;
}
?>

<div class="form-container">
    <h3>Edit Surat Masuk</h3>
    <hr style="margin:10px 0 20px 0; border:0; border-top:1px solid #ddd;">

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat"
                   value="<?= htmlspecialchars($data['nomor_surat']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat"
                   value="<?= htmlspecialchars($data['tanggal_surat']); ?>" required>
        </div>

        <div class="form-group">
            <label>Pengirim</label>
            <input type="text" name="pengirim"
                   value="<?= htmlspecialchars($data['pengirim']); ?>" required>
        </div>

        <div class="form-group">
            <label>Perihal</label>
            <textarea name="perihal" rows="4" required><?= htmlspecialchars($data['perihal']); ?></textarea>
        </div>

        <div class="form-group">
            <label>File Surat (PDF, max 2MB)</label>
            <input type="file" name="file_surat" accept=".pdf">
            <small>Kosongkan jika tidak ingin mengganti file.</small>
        </div>

        <div class="form-submit">
            <button type="submit" name="update" class="btn btn-primary">
                Update
            </button>
        </div>

    </form>
</div>

<?php
/* ======================
   PROSES UPDATE
====================== */
if (isset($_POST['update'])) {

    $nomor    = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal  = $_POST['tanggal_surat'];
    $pengirim = mysqli_real_escape_string($conn, $_POST['pengirim']);
    $perihal  = mysqli_real_escape_string($conn, $_POST['perihal']);

    $file_name = $data['file_surat'];

    /* CEK GANTI FILE */
    if (!empty($_FILES['file_surat']['name'])) {

        if ($_FILES['file_surat']['error'] !== 0) {
            echo "<script>alert('Upload file gagal!');</script>";
            exit;
        }

        $tmp_name  = $_FILES['file_surat']['tmp_name'];
        $file_size = $_FILES['file_surat']['size'];
        $file_ext  = strtolower(pathinfo($_FILES['file_surat']['name'], PATHINFO_EXTENSION));

        if ($file_ext !== "pdf") {
            echo "<script>alert('File harus PDF!');</script>";
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2MB!');</script>";
            exit;
        }

        $safe_name = preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['file_surat']['name']);
        $new_name  = time() . "_" . $safe_name;

        $upload_path = $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $new_name;

        if (!move_uploaded_file($tmp_name, $upload_path)) {
            echo "<script>alert('Gagal upload file baru!');</script>";
            exit;
        }

        /* HAPUS FILE LAMA */
        $old_path = $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $file_name;
        if (!empty($file_name) && file_exists($old_path)) {
            unlink($old_path);
        }

        $file_name = $new_name;
    }

    /* UPDATE DATABASE */
    $update = mysqli_query($conn, "
        UPDATE surat_masuk SET
        nomor_surat='$nomor',
        tanggal_surat='$tanggal',
        pengirim='$pengirim',
        perihal='$perihal',
        file_surat='$file_name'
        WHERE id=$id
    ");

    if ($update) {
        header("Location: ../../admin.php?page=surat_masuk");
        exit;
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>