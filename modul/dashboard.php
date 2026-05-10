<?php
include $_SERVER['DOCUMENT_ROOT'] . "/arsip_surat/config/koneksi.php";

/* ======================
   TAHUN AKTIF
====================== */
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date("Y");

/* ======================
   TOTAL SURAT MASUK
====================== */
$total_masuk = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM surat_masuk")
)['total'] ?? 0;

/* ======================
   TOTAL SURAT KELUAR
====================== */
$total_keluar = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM surat_keluar")
)['total'] ?? 0;

/* ======================
   STATISTIK MASUK PER BULAN
====================== */
$q_masuk = mysqli_query($conn, "
    SELECT MONTH(tanggal_surat) as bulan, COUNT(*) as jumlah
    FROM surat_masuk
    WHERE YEAR(tanggal_surat) = $tahun
    GROUP BY MONTH(tanggal_surat)
");

$data_masuk = [];
while ($row = mysqli_fetch_assoc($q_masuk)) {
    $data_masuk[(int)$row['bulan']] = (int)$row['jumlah'];
}

/* ======================
   STATISTIK KELUAR PER BULAN
====================== */
$q_keluar = mysqli_query($conn, "
    SELECT MONTH(tanggal_surat) as bulan, COUNT(*) as jumlah
    FROM surat_keluar
    WHERE YEAR(tanggal_surat) = $tahun
    GROUP BY MONTH(tanggal_surat)
");

$data_keluar = [];
while ($row = mysqli_fetch_assoc($q_keluar)) {
    $data_keluar[(int)$row['bulan']] = (int)$row['jumlah'];
}

/* ======================
   NILAI MAKSIMUM UNTUK SCALE BAR
====================== */
$max = 1;
for ($i = 1; $i <= 12; $i++) {
    $max = max(
        $max,
        $data_masuk[$i] ?? 0,
        $data_keluar[$i] ?? 0
    );
}

/* ======================
   NAMA BULAN
====================== */
$nama_bulan = [
    1 => "Januari", 2 => "Februari", 3 => "Maret",
    4 => "April",   5 => "Mei",      6 => "Juni",
    7 => "Juli",    8 => "Agustus",  9 => "September",
    10 => "Oktober",11 => "November",12 => "Desember"
];
?>

<div class="page-header">
    <h3>Dashboard Statistik</h3>
</div>

<!-- FILTER TAHUN -->
<div class="card" style="margin-bottom:20px;">
    <form method="GET">
        <input type="hidden" name="page" value="dashboard">
        <label><strong>Pilih Tahun:</strong></label>
        <select name="tahun" onchange="this.form.submit()">
            <?php
            $tahun_sekarang = date("Y");
            for ($y = $tahun_sekarang; $y >= 2020; $y--) {
                $selected = ($y == $tahun) ? "selected" : "";
                echo "<option value='$y' $selected>$y</option>";
            }
            ?>
        </select>
    </form>
</div>

<!-- TOTAL CARD -->
<div class="card-container">
    <div class="card">
        <h4>Total Surat Masuk</h4>
        <h2><?php echo $total_masuk; ?></h2>
    </div>

    <div class="card">
        <h4>Total Surat Keluar</h4>
        <h2><?php echo $total_keluar; ?></h2>
    </div>
</div>

<!-- STATISTIK BULANAN -->
<div class="card" style="margin-top:25px;">
    <h3>Statistik Surat Tahun <?php echo $tahun; ?></h3>

    <?php for ($i = 1; $i <= 12; $i++): 

        $masuk  = $data_masuk[$i] ?? 0;
        $keluar = $data_keluar[$i] ?? 0;

        $width_masuk  = ($masuk / $max) * 100;
        $width_keluar = ($keluar / $max) * 100;
    ?>

        <div class="chart-label">
            <strong><?php echo $nama_bulan[$i]; ?></strong>
        </div>

        <div class="stat-info">
            Masuk: <?php echo $masuk; ?> |
            Keluar: <?php echo $keluar; ?>
        </div>

        <!-- BAR MASUK -->
        <div class="chart-bar">
            <div class="chart-fill"
                 style="width: <?php echo $width_masuk; ?>%;">
            </div>
        </div>

        <!-- BAR KELUAR -->
        <div class="chart-bar" style="margin-top:6px;">
            <div class="chart-fill"
                 style="background: linear-gradient(90deg,#1565c0,#42a5f5);
                        width: <?php echo $width_keluar; ?>%;">
            </div>
        </div>

        <hr style="margin:15px 0; border:0; border-top:1px solid #eee;">

    <?php endfor; ?>
</div>