<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$tipe  = (isset($_GET['tipe']) && $_GET['tipe'] === 'berita') ? 'berita' : 'jurusan';
$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

// Data awal form
$kode_jurusan = "";
$nama_jurusan = "";
$deskripsi    = "";
$kuota        = 36;

$judul    = "";
$kategori = "Kegiatan";
$isi      = "";
$tanggal  = date("Y-m-d");

// Jika mode edit, ambil data lama
if ($id > 0) {
    if ($tipe === 'jurusan') {
        $q = mysqli_query($conn, "SELECT * FROM jurusan WHERE id = $id LIMIT 1");
        if ($row = mysqli_fetch_assoc($q)) {
            $kode_jurusan = $row['kode_jurusan'];
            $nama_jurusan = $row['nama_jurusan'];
            $deskripsi    = $row['deskripsi'];
            $kuota        = (int)$row['kuota'];
        }
    } else {
        $q = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id LIMIT 1");
        if ($row = mysqli_fetch_assoc($q)) {
            $judul    = $row['judul'];
            $kategori = $row['kategori'];
            $isi      = $row['isi'];
            $tanggal  = $row['tanggal'];
        }
    }
}

// Proses simpan form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe_post = ($_POST['tipe_data'] ?? 'jurusan') === 'berita' ? 'berita' : 'jurusan';
    $id_post   = (int)($_POST['id_data'] ?? 0);

    if ($tipe_post === 'jurusan') {
        $kode_jurusan = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_jurusan'] ?? '')));
        $nama_jurusan = mysqli_real_escape_string($conn, trim($_POST['nama_jurusan'] ?? ''));
        $deskripsi    = mysqli_real_escape_string($conn, trim($_POST['deskripsi'] ?? ''));
        $kuota        = (int)($_POST['kuota'] ?? 36);

        if ($kode_jurusan === "" || $nama_jurusan === "" || $deskripsi === "") {
            $error = "Kode jurusan, nama jurusan, dan deskripsi wajib diisi.";
        } else {
            if ($id_post > 0) {
                $sql = "UPDATE jurusan SET kode_jurusan='$kode_jurusan', nama_jurusan='$nama_jurusan', deskripsi='$deskripsi', kuota=$kuota WHERE id=$id_post";
            } else {
                $sql = "INSERT INTO jurusan (kode_jurusan, nama_jurusan, deskripsi, kuota) VALUES ('$kode_jurusan', '$nama_jurusan', '$deskripsi', $kuota)";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: data-master.php");
                exit;
            } else {
                $error = "Gagal menyimpan data jurusan: " . mysqli_error($conn);
            }
        }
    } else {
        $judul    = mysqli_real_escape_string($conn, trim($_POST['judul'] ?? ''));
        $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? 'Kegiatan');
        $isi      = mysqli_real_escape_string($conn, trim($_POST['isi'] ?? ''));
        $tanggal  = mysqli_real_escape_string($conn, $_POST['tanggal'] ?? date("Y-m-d"));

        if ($judul === "" || $isi === "") {
            $error = "Judul berita dan isi konten wajib diisi.";
        } else {
            if ($id_post > 0) {
                $sql = "UPDATE berita SET judul='$judul', kategori='$kategori', isi='$isi', tanggal='$tanggal' WHERE id=$id_post";
            } else {
                $sql = "INSERT INTO berita (judul, kategori, isi, tanggal) VALUES ('$judul', '$kategori', '$isi', '$tanggal')";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: data-master.php");
                exit;
            } else {
                $error = "Gagal menyimpan data berita: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? 'Edit' : 'Tambah'; ?> Data - SMK Mutiara Indah 2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass-strong">
            <a href="../index.php" class="brand">
                <span>SMK Mutiara 2</span>
                <span class="brand-badge">Admin</span>
            </a>

            <ul class="sidebar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="data-master.php">Data Master & PPDB</a></li>
                <li><a href="form.php" class="active">Tambah Data</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website Publik</a></li>
                <li><a href="../logout.php" style="color: #dc2626;">Logout</a></li>
            </ul>
        </aside>

        <main>
            <div class="form-box glass-strong">
                <span class="badge">Formulir Admin</span>
                <h1 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 6px;">
                    <?= $id > 0 ? 'Edit Data' : 'Tambah Data'; ?> <?= ucfirst($tipe); ?>
                </h1>
                <p style="color: var(--text-muted); margin-bottom: 16px;">
                    Pilih jenis data yang ingin dikelola lalu simpan perubahan ke database.
                </p>

                <div style="display: flex; gap: 8px; margin-bottom: 20px;">
                    <a href="form.php?tipe=jurusan" class="btn <?= $tipe === 'jurusan' ? 'btn-primary' : 'btn-glass'; ?> btn-sm">Form Jurusan</a>
                    <a href="form.php?tipe=berita" class="btn <?= $tipe === 'berita' ? 'btn-primary' : 'btn-glass'; ?> btn-sm">Form Berita</a>
                </div>

                <?php if ($error !== "") : ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="tipe_data" value="<?= htmlspecialchars($tipe); ?>">
                    <input type="hidden" name="id_data" value="<?= (int)$id; ?>">

                    <?php if ($tipe === 'jurusan') : ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="kode_jurusan">Kode Jurusan</label>
                                <input type="text" id="kode_jurusan" name="kode_jurusan" value="<?= htmlspecialchars($kode_jurusan); ?>" required placeholder="Contoh: RPL">
                            </div>

                            <div class="form-group">
                                <label for="kuota">Kuota Siswa</label>
                                <input type="number" id="kuota" name="kuota" value="<?= (int)$kuota; ?>" min="1" required>
                            </div>

                            <div class="form-group full">
                                <label for="nama_jurusan">Nama Kompetensi Keahlian</label>
                                <input type="text" id="nama_jurusan" name="nama_jurusan" value="<?= htmlspecialchars($nama_jurusan); ?>" required placeholder="Contoh: Rekayasa Perangkat Lunak">
                            </div>

                            <div class="form-group full">
                                <label for="deskripsi">Deskripsi Jurusan</label>
                                <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan fokus pembelajaran dan prospek jurusan..."><?= htmlspecialchars($deskripsi); ?></textarea>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="kategori">Kategori</label>
                                <select id="kategori" name="kategori">
                                    <option value="Pengumuman" <?= $kategori === 'Pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                                    <option value="Prestasi" <?= $kategori === 'Prestasi' ? 'selected' : ''; ?>>Prestasi</option>
                                    <option value="Kegiatan" <?= $kategori === 'Kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="tanggal">Tanggal Terbit</label>
                                <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($tanggal); ?>" required>
                            </div>

                            <div class="form-group full">
                                <label for="judul">Judul Berita / Pengumuman</label>
                                <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($judul); ?>" required placeholder="Masukkan judul berita">
                            </div>

                            <div class="form-group full">
                                <label for="isi">Isi Berita</label>
                                <textarea id="isi" name="isi" rows="5" required placeholder="Tulis isi lengkap berita atau pengumuman..."><?= htmlspecialchars($isi); ?></textarea>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                        <a href="data-master.php" class="btn btn-glass">Batal / Kembali</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
