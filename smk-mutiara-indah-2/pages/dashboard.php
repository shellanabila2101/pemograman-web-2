<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Ambil statistik utama dari database
$total_jurusan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM jurusan"))['jml'] ?? 0;
$total_berita  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM berita"))['jml'] ?? 0;
$total_ppdb    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM ppdb"))['jml'] ?? 0;
$ppdb_menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM ppdb WHERE status_seleksi = 'Menunggu'"))['jml'] ?? 0;

// Ambil 5 pendaftar PPDB terbaru
$ppdb_terbaru = mysqli_query($conn, "SELECT * FROM ppdb ORDER BY tanggal_daftar DESC, id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMK Mutiara Indah 2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar glass-strong">
            <a href="../index.php" class="brand">
                <span>SMK Mutiara 2</span>
                <span class="brand-badge">Admin</span>
            </a>
            <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 8px;">
                Login sebagai: <strong><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Administrator'); ?></strong>
            </p>

            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="data-master.php">Data Master & PPDB</a></li>
                <li><a href="form.php">Tambah Data</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website Publik</a></li>
                <li><a href="../logout.php" style="color: #dc2626;">Logout</a></li>
            </ul>
        </aside>

        <!-- Konten Utama -->
        <main>
            <div class="card glass-strong" style="margin-bottom: 22px;">
                <span class="badge">Ringkasan Sistem</span>
                <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 4px;">Dashboard Admin Panel</h1>
                <p>Pantau statistik jurusan, berita sekolah, serta pendaftaran PPDB secara real-time.</p>
            </div>

            <div class="grid-3" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 24px;">
                <div class="stat-card glass">
                    <h3><?= (int)$total_jurusan; ?></h3>
                    <span>Total Jurusan</span>
                </div>
                <div class="stat-card glass">
                    <h3><?= (int)$total_berita; ?></h3>
                    <span>Berita Terpublikasi</span>
                </div>
                <div class="stat-card glass">
                    <h3><?= (int)$total_ppdb; ?></h3>
                    <span>Total Pendaftar PPDB</span>
                </div>
                <div class="stat-card glass">
                    <h3><?= (int)$ppdb_menunggu; ?></h3>
                    <span>Menunggu Verifikasi</span>
                </div>
            </div>

            <div class="card glass-strong">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <h3 style="margin-bottom: 2px;">Pendaftar PPDB Terbaru</h3>
                        <p style="font-size: 0.86rem;">5 pendaftaran terbaru yang masuk dari formulir halaman depan.</p>
                    </div>
                    <a href="data-master.php" class="btn btn-primary btn-sm">Kelola Semua Data</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Daftar</th>
                                <th>Nama Siswa</th>
                                <th>Asal Sekolah</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($ppdb_terbaru) > 0) : ?>
                                <?php while ($row = mysqli_fetch_assoc($ppdb_terbaru)) : ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['no_pendaftaran']); ?></strong></td>
                                        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><?= htmlspecialchars($row['asal_sekolah']); ?></td>
                                        <td><?= htmlspecialchars($row['pilihan_jurusan']); ?></td>
                                        <td><span class="badge" style="margin-bottom: 0;"><?= htmlspecialchars($row['status_seleksi']); ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Belum ada data pendaftar PPDB.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
