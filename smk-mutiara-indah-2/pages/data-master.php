<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$notif = "";
$error = "";

// Update status seleksi PPDB
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status_ppdb'])) {
    $id_ppdb = (int)($_POST['id_ppdb'] ?? 0);
    $status  = trim($_POST['status_seleksi'] ?? 'Menunggu');
    $allowed = ['Menunggu', 'Diterima', 'Ditolak'];

    if ($id_ppdb > 0 && in_array($status, $allowed, true)) {
        $status_safe = mysqli_real_escape_string($conn, $status);
        $sql_update  = "UPDATE ppdb SET status_seleksi = '$status_safe' WHERE id = $id_ppdb";
        if (mysqli_query($conn, $sql_update)) {
            $notif = "Status seleksi pendaftar berhasil diperbarui menjadi <strong>" . htmlspecialchars($status) . "</strong>.";
        } else {
            $error = "Gagal memperbarui status seleksi: " . mysqli_error($conn);
        }
    }
}

// Hapus data berdasarkan tipe (jurusan, berita, ppdb)
if (isset($_GET['hapus']) && isset($_GET['tipe'])) {
    $id   = (int)$_GET['hapus'];
    $tipe = $_GET['tipe'];

    if ($id > 0) {
        if ($tipe === 'jurusan') {
            if (mysqli_query($conn, "DELETE FROM jurusan WHERE id = $id")) {
                $notif = "Data jurusan berhasil dihapus.";
            } else {
                $error = "Gagal menghapus data jurusan: " . mysqli_error($conn);
            }
        } elseif ($tipe === 'berita') {
            if (mysqli_query($conn, "DELETE FROM berita WHERE id = $id")) {
                $notif = "Data berita berhasil dihapus.";
            } else {
                $error = "Gagal menghapus data berita: " . mysqli_error($conn);
            }
        } elseif ($tipe === 'ppdb') {
            if (mysqli_query($conn, "DELETE FROM ppdb WHERE id = $id")) {
                $notif = "Data pendaftar PPDB berhasil dihapus.";
            } else {
                $error = "Gagal menghapus data pendaftar PPDB: " . mysqli_error($conn);
            }
        }
    }
}

$jurusan_list = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY id ASC");
$berita_list  = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC");
$ppdb_list    = mysqli_query($conn, "SELECT * FROM ppdb ORDER BY tanggal_daftar DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master &amp; PPDB - SMK Mutiara Indah 2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass-strong">
            <a href="../index.php" class="brand">
                <span>SMK Mutiara 2</span>
                <span class="brand-badge">Admin</span>
            </a>
            <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 8px;">
                Login sebagai: <strong><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Administrator'); ?></strong>
            </p>

            <ul class="sidebar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="data-master.php" class="active">Data Master &amp; PPDB</a></li>
                <li><a href="form.php">Tambah Data</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website Publik</a></li>
                <li><a href="../logout.php" style="color: #dc2626;">Logout</a></li>
            </ul>
        </aside>

        <main>
            <div class="card glass-strong" style="margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <span class="badge">Manajemen Konten &amp; Seleksi</span>
                    <h1 style="font-size: 1.55rem; font-weight: 800; margin-bottom: 4px;">Data Master &amp; Pendaftar PPDB</h1>
                    <p>Kelola kompetensi keahlian, berita sekolah, serta status pendaftaran siswa baru.</p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="form.php?tipe=jurusan" class="btn btn-primary btn-sm">+ Jurusan</a>
                    <a href="form.php?tipe=berita" class="btn btn-glass btn-sm">+ Berita</a>
                </div>
            </div>

            <?php if ($notif !== "") : ?>
                <div class="alert alert-success"><?= $notif; ?></div>
            <?php endif; ?>

            <?php if ($error !== "") : ?>
                <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Tabel Data Jurusan -->
            <div class="card glass-strong" style="margin-bottom: 24px;">
                <h3 style="margin-bottom: 12px;">Data Master Jurusan</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Jurusan</th>
                                <th>Kuota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($jurusan_list && mysqli_num_rows($jurusan_list) > 0) : ?>
                                <?php while ($j = mysqli_fetch_assoc($jurusan_list)) : ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($j['kode_jurusan']); ?></strong></td>
                                        <td><?= htmlspecialchars($j['nama_jurusan']); ?></td>
                                        <td><?= (int)$j['kuota']; ?> Siswa</td>
                                        <td>
                                            <a href="form.php?tipe=jurusan&id=<?= (int)$j['id']; ?>" class="btn btn-glass btn-sm">Edit</a>
                                            <a href="data-master.php?tipe=jurusan&hapus=<?= (int)$j['id']; ?>" class="btn btn-danger btn-sm" data-confirm="Yakin ingin menghapus jurusan ini?">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada data jurusan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Data Berita -->
            <div class="card glass-strong" style="margin-bottom: 24px;">
                <h3 style="margin-bottom: 12px;">Data Berita &amp; Pengumuman</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Judul Berita</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($berita_list && mysqli_num_rows($berita_list) > 0) : ?>
                                <?php while ($b = mysqli_fetch_assoc($berita_list)) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['tanggal']); ?></td>
                                        <td><span class="badge" style="margin-bottom: 0;"><?= htmlspecialchars($b['kategori']); ?></span></td>
                                        <td><?= htmlspecialchars($b['judul']); ?></td>
                                        <td>
                                            <a href="form.php?tipe=berita&id=<?= (int)$b['id']; ?>" class="btn btn-glass btn-sm">Edit</a>
                                            <a href="data-master.php?tipe=berita&hapus=<?= (int)$b['id']; ?>" class="btn btn-danger btn-sm" data-confirm="Yakin ingin menghapus berita ini?">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada data berita.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Pendaftar PPDB -->
            <div class="card glass-strong">
                <h3 style="margin-bottom: 12px;">Data Pendaftar PPDB</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Daftar</th>
                                <th>Nama Lengkap</th>
                                <th>Asal Sekolah</th>
                                <th>Jurusan</th>
                                <th>Status &amp; Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($ppdb_list && mysqli_num_rows($ppdb_list) > 0) : ?>
                                <?php while ($p = mysqli_fetch_assoc($ppdb_list)) : ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($p['no_pendaftaran']); ?></strong></td>
                                        <td><?= htmlspecialchars($p['nama_lengkap']); ?></td>
                                        <td><?= htmlspecialchars($p['asal_sekolah']); ?></td>
                                        <td><?= htmlspecialchars($p['pilihan_jurusan']); ?></td>
                                        <td>
                                            <form method="POST" action="" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                                <input type="hidden" name="id_ppdb" value="<?= (int)$p['id']; ?>">
                                                <select name="status_seleksi" style="width: auto; padding: 5px 8px; font-size: 0.82rem;">
                                                    <option value="Menunggu" <?= $p['status_seleksi'] === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                                    <option value="Diterima" <?= $p['status_seleksi'] === 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                                    <option value="Ditolak" <?= $p['status_seleksi'] === 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                </select>
                                                <button type="submit" name="update_status_ppdb" class="btn btn-primary btn-sm">Simpan</button>
                                                <a href="data-master.php?tipe=ppdb&hapus=<?= (int)$p['id']; ?>" class="btn btn-danger btn-sm" data-confirm="Hapus data pendaftar ini?">Hapus</a>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada data pendaftar PPDB.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
