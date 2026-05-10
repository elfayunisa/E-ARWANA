<?php
$page = $_GET['page'] ?? 'dashboard';
?>

<aside class="sidebar">
    <div class="logo">
        <h2>Sistem Arsip</h2>
        <small>E-ARWANA</small>
    </div>

    <nav>

        <a href="admin.php"
           class="<?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
           Dashboard
        </a>

        <a href="admin.php?page=surat_masuk"
           class="<?php echo ($page == 'surat_masuk') ? 'active' : ''; ?>">
           Surat Masuk
        </a>

        <a href="admin.php?page=surat_keluar"
           class="<?php echo ($page == 'surat_keluar') ? 'active' : ''; ?>">
           Surat Keluar
        </a>

        <?php if ($_SESSION['role'] === 'admin'): ?>

            <a href="admin.php?page=tambah_surat_masuk"
               class="<?php echo ($page == 'tambah_surat_masuk') ? 'active' : ''; ?>">
               Tambah Surat Masuk
            </a>

            <a href="admin.php?page=tambah_surat_keluar"
               class="<?php echo ($page == 'tambah_surat_keluar') ? 'active' : ''; ?>">
               Tambah Surat Keluar
            </a>

        <?php endif; ?>

    </nav>

    <div class="sidebar-footer">
        <small>Online</small>
    </div>
</aside>

<main class="content">

<?php
// ==============================
// JUDUL TOPBAR DINAMIS
// ==============================
$judul = "Dashboard";

if ($page == 'surat_masuk') {
    $judul = "Data Surat Masuk";
} elseif ($page == 'surat_keluar') {
    $judul = "Data Surat Keluar";
} elseif ($page == 'tambah_surat_masuk') {
    $judul = "Tambah Surat Masuk";
} elseif ($page == 'tambah_surat_keluar') {
    $judul = "Tambah Surat Keluar";
}
?>

<div class="topbar">
    <div class="topbar-left">
        <h3><?php echo $judul; ?></h3>
    </div>
    <div class="topbar-right">
        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>