<?php
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* PROTEKSI LOGIN */
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../../login.php");
    exit;
}

/* ROLE */
$role = $_SESSION['role'] ?? 'user';

/* SORTING */
$allowed_columns = ['nomor_surat', 'tanggal_surat', 'pengirim', 'perihal'];

$sort  = (isset($_GET['sort']) && in_array($_GET['sort'], $allowed_columns))
    ? $_GET['sort']
    : 'id';

$order = (isset($_GET['order']) && $_GET['order'] === 'ASC')
    ? 'ASC'
    : 'DESC';

/* PAGINATION */
$limit = 5;
$page  = (isset($_GET['hal']) && is_numeric($_GET['hal']) && $_GET['hal'] > 0)
    ? (int)$_GET['hal']
    : 1;

$offset = ($page - 1) * $limit;

/* FILTER */
$keyword   = $_GET['keyword']   ?? "";
$tgl_awal  = $_GET['tgl_awal']  ?? "";
$tgl_akhir = $_GET['tgl_akhir'] ?? "";

$where = [];

if ($keyword !== "") {
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
    $where[] = "(nomor_surat LIKE '%$keyword_safe%' 
                OR pengirim LIKE '%$keyword_safe%' 
                OR perihal LIKE '%$keyword_safe%')";
}

if ($tgl_awal !== "" && $tgl_akhir !== "") {
    $where[] = "(tanggal_surat BETWEEN '$tgl_awal' AND '$tgl_akhir')";
}

$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

/* TOTAL DATA */
$count_query = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM surat_masuk
    $where_sql
");

$count_data  = mysqli_fetch_assoc($count_query);
$total_data  = (int)$count_data['total'];
$total_pages = $total_data > 0 ? ceil($total_data / $limit) : 1;
$start_data = ($total_data > 0) ? $offset + 1 : 0;
$end_data   = min($offset + $limit, $total_data);

/* AMBIL DATA */
$query = mysqli_query($conn, "
    SELECT *
    FROM surat_masuk
    $where_sql
    ORDER BY $sort $order
    LIMIT $limit OFFSET $offset
");

$query_string = "&keyword=" . urlencode($keyword) .
                "&tgl_awal=" . urlencode($tgl_awal) .
                "&tgl_akhir=" . urlencode($tgl_akhir);
?>

<div class="page-header">
    <h3>Data Surat Masuk</h3>

    <?php if ($role === 'admin'): ?>
        <a href="admin.php?page=tambah_surat" class="btn btn-primary">
            + Tambah Data
        </a>
    <?php endif; ?>
</div>

<br><br>

<form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="surat_masuk">

    <input type="text" name="keyword"
           placeholder="Cari nomor/pengirim/perihal..."
           value="<?php echo htmlspecialchars($keyword); ?>">

    <input type="date" name="tgl_awal"
           value="<?php echo htmlspecialchars($tgl_awal); ?>">

    <input type="date" name="tgl_akhir"
           value="<?php echo htmlspecialchars($tgl_akhir); ?>">

    <button type="submit">Filter</button>
</form>

<div class="card">
<table class="table">
<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal</th>
    <th>Pengirim</th>
    <th>Perihal</th>
    <th>File</th>
    <th>Aksi</th>
</tr>

<?php
$no = $offset + 1;

if ($total_data > 0) {
    while ($data = mysqli_fetch_assoc($query)) {

        $file_name = $data['file_surat'];
        $file_abs  = $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/uploads/" . $file_name;
        $file_rel  = "uploads/" . $file_name;
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($data['nomor_surat']); ?></td>
    <td><?php echo htmlspecialchars($data['tanggal_surat']); ?></td>
    <td><?php echo htmlspecialchars($data['pengirim']); ?></td>
    <td><?php echo htmlspecialchars($data['perihal']); ?></td>

    <td style="text-align:center;">
        <?php if (!empty($file_name) && file_exists($file_abs)): ?>
            <a href="<?php echo $file_rel; ?>" target="_blank" 
               class="btn btn-file">📄 Lihat</a>
        <?php else: ?>
            <span class="file-missing">Tidak ada</span>
        <?php endif; ?>
    </td>

    <td style="text-align:center;">
        <?php if ($role === 'admin'): ?>
            <div class="action-buttons">
                <a href="admin.php?page=edit_surat&id=<?php echo $data['id']; ?>" 
                   class="btn btn-edit">✏ Edit</a>

                <a href="admin.php?page=hapus_surat&id=<?php echo $data['id']; ?>" 
                   class="btn btn-delete"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                   🗑 Hapus
                </a>
            </div>
        <?php else: ?>
            <span style="color:gray;">View Only</span>
        <?php endif; ?>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='7' align='center'>Tidak ada data ditemukan.</td></tr>";
}
?>
</table>
</div>
<!-- PAGINATION + INFO -->
<div class="pagination-wrapper">

    <div class="table-info">
        Menampilkan <?php echo $start_data; ?> – 
        <?php echo $end_data; ?> 
        dari <?php echo $total_data; ?> data
    </div>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?page=surat_masuk&hal=<?php echo $page-1; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; echo $query_string; ?>">
                « Prev
            </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i == $page): ?>
                <strong><?php echo $i; ?></strong>
            <?php else: ?>
                <a href="?page=surat_masuk&hal=<?php echo $i; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; echo $query_string; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=surat_masuk&hal=<?php echo $page+1; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; echo $query_string; ?>">
                Next »
            </a>
        <?php endif; ?>

    </div>

</div>