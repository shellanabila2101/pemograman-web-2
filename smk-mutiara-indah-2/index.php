<?php
include 'config/koneksi.php';

if (!function_exists('get_img_src')) {
    /**
     * Mencari file gambar di assets/img/ (mendukung .jpg, .jpeg, .png, .webp)
     * Jika belum ada, mengembalikan SVG placeholder aman agar tidak broken image.
     */
    function get_img_src(string $relativePath, string $label = 'SMK Mutiara Indah 2', string $bg = '#2563eb'): string {
        $cleanRel = ltrim($relativePath, '/');
        $info     = pathinfo($cleanRel);
        $dir      = isset($info['dirname']) && $info['dirname'] !== '.' ? $info['dirname'] . '/' : '';
        $filename = $info['filename'] ?? 'image';
        $origExt  = strtolower($info['extension'] ?? 'jpg');

        $candidates = array_unique([
            $dir . $filename . '.' . $origExt,
            $dir . $filename . '.jpg',
            $dir . $filename . '.jpeg',
            $dir . $filename . '.png',
            $dir . $filename . '.webp',
        ]);

        foreach ($candidates as $cand) {
            $fullPath = __DIR__ . '/' . $cand;
            if (file_exists($fullPath) && is_file($fullPath)) {
                $ver = filemtime($fullPath);
                return htmlspecialchars($cand . '?v=' . $ver, ENT_QUOTES, 'UTF-8');
            }
        }

        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $safeFile  = htmlspecialchars($dir . $filename . '.jpg', ENT_QUOTES, 'UTF-8');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">'
             . '<rect width="800" height="450" fill="' . $bg . '" fill-opacity="0.14"/>'
             . '<rect x="24" y="24" width="752" height="402" rx="20" fill="#ffffff" fill-opacity="0.78" stroke="' . $bg . '" stroke-opacity="0.35" stroke-width="3"/>'
             . '<text x="400" y="205" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#0f172a">' . $safeLabel . '</text>'
             . '<text x="400" y="244" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#475569">Taruh file: ' . $safeFile . '</text>'
             . '</svg>';
        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }
}

// Kumpulan path foto utama di folder assets/img/
$foto_aset = [
    'hero'         => 'assets/img/hero-sekolah.jpg',
    'kepsek'       => 'assets/img/kepala-sekolah.jpg',
    'parkiran'     => 'assets/img/area-parkiran.jpg',
    'kantin'       => 'assets/img/kantin.jpg',
    'lab_komputer' => 'assets/img/lab-komputer.jpg',
    'lap_indoor'   => 'assets/img/lapangan-indoor.jpg',
    'lap_outdoor'  => 'assets/img/lapangan-outdoor.jpg',
    'perpustakaan' => 'assets/img/perpustakaan.jpg',
    'ruang_kelas'  => 'assets/img/ruang-kelas.jpg',
];

// Ambil statistik
$jml_jurusan = 0;
$jml_ppdb    = 0;

$q_jurusan_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jurusan");
if ($q_jurusan_count && $row = mysqli_fetch_assoc($q_jurusan_count)) {
    $jml_jurusan = (int)$row['total'];
}

$q_ppdb_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM ppdb");
if ($q_ppdb_count && $row = mysqli_fetch_assoc($q_ppdb_count)) {
    $jml_ppdb = (int)$row['total'];
}

// Ambil data jurusan & berita
$jurusan_res = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY id ASC");
$berita_res  = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC LIMIT 6");

// Data Kepala Sekolah
$foto_kepsek    = get_img_src($foto_aset['kepsek'], 'Kepala Sekolah SMK Mutiara Indah 2', '#1e3a8a');
$nama_kepsek    = 'Prof. Dr.-Ing. H. Bacharuddin Jusuf Habibie';
$jabatan_kepsek = 'Kepala Sekolah SMK Mutiara Indah 2';

// Data fasilitas sekolah
$fasilitas_list = [
    [
        'nama'        => 'Area Parkiran',
        'badge'       => 'Sarana',
        'badge_class' => '',
        'deskripsi'   => 'Area parkir yang tertata dan aman untuk siswa, guru, serta tamu sekolah.',
        'img'         => $foto_aset['parkiran'],
    ],
    [
        'nama'        => 'Kantin',
        'badge'       => 'Kesejahteraan',
        'badge_class' => 'badge-amber',
        'deskripsi'   => 'Kantin bersih dan nyaman dengan pilihan makanan serta minuman sehat bagi warga sekolah.',
        'img'         => $foto_aset['kantin'],
    ],
    [
        'nama'        => 'Lab Komputer',
        'badge'       => 'Praktik Industri',
        'badge_class' => 'badge-teal',
        'deskripsi'   => 'Laboratorium komputer untuk praktik pemrograman, jaringan, administrasi perkantoran, dan ujian berbasis komputer.',
        'img'         => $foto_aset['lab_komputer'],
    ],
    [
        'nama'        => 'Lapangan Indoor',
        'badge'       => 'Olahraga & Kegiatan',
        'badge_class' => '',
        'deskripsi'   => 'Lapangan tertutup untuk latihan olahraga, ekstrakurikuler, dan kegiatan siswa di segala cuaca.',
        'img'         => $foto_aset['lap_indoor'],
    ],
    [
        'nama'        => 'Lapangan Outdoor',
        'badge'       => 'Olahraga & Upacara',
        'badge_class' => 'badge-teal',
        'deskripsi'   => 'Lapangan terbuka yang luas untuk upacara bendera, olahraga luar ruangan, dan aktivitas bersama.',
        'img'         => $foto_aset['lap_outdoor'],
    ],
    [
        'nama'        => 'Perpustakaan',
        'badge'       => 'Literasi',
        'badge_class' => 'badge-amber',
        'deskripsi'   => 'Ruang baca dengan koleksi buku pelajaran, referensi kejuruan, dan pendukung riset siswa.',
        'img'         => $foto_aset['perpustakaan'],
    ],
    [
        'nama'        => 'Ruang Kelas',
        'badge'       => 'Pembelajaran',
        'badge_class' => '',
        'deskripsi'   => 'Ruang kelas yang kondusif dan nyaman untuk kegiatan belajar mengajar sehari-hari.',
        'img'         => $foto_aset['ruang_kelas'],
    ],
];

// Penanganan pesan kontak cepat
$kontak_pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_kontak'])) {
    $nama_pengirim  = trim($_POST['nama_pengirim'] ?? '');
    $email_pengirim = trim($_POST['email_pengirim'] ?? '');
    $isi_pesan      = trim($_POST['isi_pesan'] ?? '');

    if ($nama_pengirim !== '' && $email_pengirim !== '' && $isi_pesan !== '') {
        $kontak_pesan = "Terima kasih, <strong>" . htmlspecialchars($nama_pengirim) . "</strong>. Pesan Anda telah diterima oleh layanan informasi SMK Mutiara Indah 2.";
    }
}

$css_path = 'assets/css/style.css';
$css_ver  = file_exists(__DIR__ . '/' . $css_path) ? filemtime(__DIR__ . '/' . $css_path) : time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Mutiara Indah 2 - Profil Sekolah &amp; PPDB</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($css_path, ENT_QUOTES, 'UTF-8'); ?>?v=<?= $css_ver; ?>">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar glass-strong">
        <a href="#beranda" class="brand">
            <span>SMK Mutiara Indah 2</span>
        </a>
        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang-kami">Tentang Kami</a>
            <a href="#jurusan">Jurusan</a>
            <a href="#fasilitas">Fasilitas</a>
            <a href="#berita">Berita</a>
            <a href="#kontak">Kontak</a>
            <a href="#ppdb" class="btn btn-glass btn-sm">PPDB Online</a>
            <a href="login.php" class="btn btn-primary btn-sm">Login Admin</a>
        </div>
    </nav>

    <div class="container">
        <!-- Beranda / Hero -->
        <section id="beranda" class="hero glass-strong">
            <div>
                <span class="badge">Sekolah Menengah Kejuruan Unggulan</span>
                <h1>Learn, Grow and Shine Together</h1>
                <p>
                    SMK Mutiara Indah 2 menghadirkan pembelajaran berbasis praktik industri, fasilitas modern,
                    serta sistem informasi terpadu untuk mendukung prestasi siswa di era digital.
                </p>
                <div class="hero-actions">
                    <a href="#ppdb" class="btn btn-primary">Daftar PPDB Sekarang</a>
                    <a href="#jurusan" class="btn btn-glass">Lihat Program Keahlian</a>
                </div>
            </div>

            <div class="hero-right">
                <div class="hero-photo">
                    <img src="<?= get_img_src($foto_aset['hero'], 'SMK Mutiara Indah 2', '#2563eb'); ?>" alt="SMK Mutiara Indah 2">
                </div>
                <div class="hero-stats">
                    <div class="stat-card glass">
                        <h3><?= $jml_jurusan; ?></h3>
                        <span>Kompetensi Keahlian</span>
                    </div>
                    <div class="stat-card glass">
                        <h3><?= $jml_ppdb; ?></h3>
                        <span>Pendaftar PPDB</span>
                    </div>
                    <div class="stat-card glass">
                        <h3>A</h3>
                        <span>Akreditasi Sekolah</span>
                    </div>
                    <div class="stat-card glass">
                        <h3>100%</h3>
                        <span>Praktik &amp; Portofolio</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tentang Kami + Kepala Sekolah + Visi Misi -->
        <section id="tentang-kami" class="section">
            <div class="tentang-grid glass-strong">
                <div class="kepsek-card">
                    <img src="<?= $foto_kepsek; ?>" alt="<?= htmlspecialchars($nama_kepsek); ?>" class="kepsek-img">
                    <div class="kepsek-overlay">
                        <h3 class="kepsek-nama"><?= htmlspecialchars($nama_kepsek); ?></h3>
                        <p class="kepsek-jabatan"><?= htmlspecialchars($jabatan_kepsek); ?></p>
                    </div>
                </div>

                <div class="tentang-content">
                    <span class="tentang-tag">TENTANG KAMI</span>
                    <h2>Menciptakan Lulusan Unggul yang Siap Menghadapi Tantangan Era Digital</h2>
                    <p class="tentang-desc">
                        Selamat datang di SMK Mutiara Indah 2. Kami berkomitmen menyelenggarakan pendidikan kejuruan
                        modern berbasis teknologi terkini dan berpijak pada nilai-nilai akhlak mulia. Didukung kurikulum
                        berstandar industri serta kemitraan strategis dengan dunia kerja, kami mencetak lulusan yang tak
                        hanya terampil secara teknis, tetapi juga adaptif dan berdaya saing global.
                    </p>

                    <div class="vm-actions">
                        <button type="button" class="vm-btn" onclick="toggleVmDetail('visi')">
                            <span class="vm-icon vm-icon-blue">&#9673;</span>
                            <span class="vm-text">
                                <strong>Visi Sekolah</strong>
                                <small>Klik untuk melihat detail Visi</small>
                            </span>
                            <span class="vm-arrow">&rsaquo;</span>
                        </button>

                        <button type="button" class="vm-btn" onclick="toggleVmDetail('misi')">
                            <span class="vm-icon vm-icon-teal">&#9776;</span>
                            <span class="vm-text">
                                <strong>Misi Sekolah</strong>
                                <small>Klik untuk melihat detail Misi</small>
                            </span>
                            <span class="vm-arrow">&rsaquo;</span>
                        </button>
                    </div>

                    <div id="vm-detail-visi" class="vm-detail-box" style="display: none;">
                        <h4>Visi SMK Mutiara Indah 2</h4>
                        <p>
                            Menjadi sekolah menengah kejuruan unggulan yang berkarakter, inovatif, dan kompetitif
                            di bidang teknologi serta bisnis digital berbasis kebutuhan industri.
                        </p>
                    </div>

                    <div id="vm-detail-misi" class="vm-detail-box" style="display: none;">
                        <h4>Misi SMK Mutiara Indah 2</h4>
                        <ul>
                            <li>Menyelenggarakan pembelajaran praktik yang relevan dengan standar industri terkini.</li>
                            <li>Menumbuhkan karakter disiplin, jujur, kolaboratif, dan berjiwa wirausaha.</li>
                            <li>Mengoptimalkan sarana prasarana dan layanan digital sekolah secara berkelanjutan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu Jurusan -->
        <section id="jurusan" class="section">
            <div class="section-header">
                <h2>Kompetensi Keahlian</h2>
                <p>Data jurusan terintegrasi langsung dengan database master sekolah beserta detail penjelasan.</p>
            </div>

            <div class="grid-3">
                <?php if ($jurusan_res && mysqli_num_rows($jurusan_res) > 0) : ?>
                    <?php while ($j = mysqli_fetch_assoc($jurusan_res)) : ?>
                        <?php
                        $kode_slug   = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($j['kode_jurusan'] ?? 'jurusan')));
                        $img_jurusan = get_img_src('assets/img/' . $kode_slug . '.jpg', $j['nama_jurusan'] ?? 'Jurusan', '#2563eb');
                        ?>
                        <div class="card glass-strong">
                            <img src="<?= $img_jurusan; ?>" alt="<?= htmlspecialchars($j['nama_jurusan']); ?>" class="card-img">
                            <span class="badge"><?= htmlspecialchars($j['kode_jurusan']); ?></span>
                            <h3><?= htmlspecialchars($j['nama_jurusan']); ?></h3>
                            <p><?= htmlspecialchars($j['deskripsi'] ?? 'Program keahlian unggulan dengan pembelajaran praktik intensif.'); ?></p>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: var(--text-dark);">
                                <strong>Detail Jurusan:</strong> Fokus pada penguasaan kompetensi inti, praktik laboratorium, dan penyusunan portofolio proyek sesuai kebutuhan dunia kerja.
                            </p>
                            <p style="margin-top: 10px; font-weight: 700; color: var(--text-dark);">
                                Kuota: <?= (int)$j['kuota']; ?> Siswa
                            </p>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="card glass-strong">
                        <p>Belum ada data kompetensi keahlian.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Menu Fasilitas -->
        <section id="fasilitas" class="section">
            <div class="section-header">
                <h2>Fasilitas Sekolah</h2>
                <p>Sarana dan prasarana penunjang praktik serta kegiatan belajar siswa.</p>
            </div>

            <div class="grid-3">
                <?php foreach ($fasilitas_list as $f) : ?>
                    <div class="card glass-strong">
                        <img src="<?= get_img_src($f['img'], $f['nama'], '#0d9488'); ?>" alt="<?= htmlspecialchars($f['nama']); ?>" class="card-img">
                        <span class="badge <?= htmlspecialchars($f['badge_class']); ?>"><?= htmlspecialchars($f['badge']); ?></span>
                        <h3><?= htmlspecialchars($f['nama']); ?></h3>
                        <p><?= htmlspecialchars($f['deskripsi']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Menu Berita -->
        <section id="berita" class="section">
            <div class="section-header">
                <h2>Berita &amp; Informasi Terbaru</h2>
                <p>Kabar kegiatan sekolah, prestasi siswa, dan pengumuman penting.</p>
            </div>

            <div class="grid-3">
                <?php if ($berita_res && mysqli_num_rows($berita_res) > 0) : ?>
                    <?php $idx = 1; ?>
                    <?php while ($b = mysqli_fetch_assoc($berita_res)) : ?>
                        <?php $img_berita = get_img_src('assets/img/berita-' . $idx . '.jpg', $b['judul'] ?? 'Berita Sekolah', '#d97706'); ?>
                        <div class="card glass-strong">
                            <img src="<?= $img_berita; ?>" alt="<?= htmlspecialchars($b['judul']); ?>" class="card-img">
                            <span class="badge badge-amber"><?= htmlspecialchars($b['kategori'] ?? 'Informasi'); ?></span>
                            <h3><?= htmlspecialchars($b['judul']); ?></h3>
                            <p><?= htmlspecialchars($b['ringkasan'] ?? $b['isi'] ?? ''); ?></p>
                        </div>
                        <?php $idx++; ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="card glass-strong">
                        <p>Belum ada berita yang dipublikasikan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- PPDB Online -->
        <section id="ppdb" class="section">
            <div class="section-header">
                <h2>Pendaftaran Peserta Didik Baru (PPDB)</h2>
                <p>Isi formulir pendaftaran di bawah ini untuk mengajukan pendaftaran siswa baru.</p>
            </div>

            <div class="form-box glass-strong">
                <form method="POST" action="proses_ppdb.php" class="form-grid">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Nama lengkap calon siswa">
                    </div>

                    <div class="form-group">
                        <label for="asal_sekolah">Asal Sekolah</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah" required placeholder="SMP / MTs asal">
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No. HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" required placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="form-group">
                        <label for="pilihan_jurusan">Pilihan Jurusan</label>
                        <select id="pilihan_jurusan" name="pilihan_jurusan" required>
                            <option value="">-- Pilih Kompetensi Keahlian --</option>
                            <?php
                            $jurusan_opt = mysqli_query($conn, "SELECT nama_jurusan FROM jurusan ORDER BY id ASC");
                            if ($jurusan_opt) {
                                while ($jo = mysqli_fetch_assoc($jurusan_opt)) {
                                    $nj = htmlspecialchars($jo['nama_jurusan']);
                                    echo "<option value=\"{$nj}\">{$nj}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="3" required placeholder="Alamat domisili calon siswa"></textarea>
                    </div>

                    <div class="form-group full" style="margin-bottom: 0;">
                        <button type="submit" class="btn btn-primary">Kirim Pendaftaran PPDB</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Menu Kontak -->
        <section id="kontak" class="section">
            <div class="section-header">
                <h2>Kontak Sekolah</h2>
                <p>Hubungi bagian administrasi dan informasi SMK Mutiara Indah 2.</p>
            </div>

            <div class="grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                <div class="card glass-strong">
                    <span class="badge">Informasi Resmi</span>
                    <h3>SMK Mutiara Indah 2</h3>
                    <p style="margin-bottom: 10px;"><strong>Alamat:</strong> Jl. Pendidikan No. 2, Kota Tangerang, Banten</p>
                    <p style="margin-bottom: 10px;"><strong>Email:</strong> info@smkmutiaraindah2.sch.id</p>
                    <p style="margin-bottom: 10px;"><strong>Telepon / WhatsApp:</strong> 085779200954</p>
                    <p><strong>Jam Layanan:</strong> Senin – Jumat, 07.30 – 16.00 WIB</p>
                </div>

                <div class="form-box glass-strong" style="padding: 24px;">
                    <h3 style="margin-bottom: 12px;">Kirim Pesan Cepat</h3>
                    <?php if ($kontak_pesan !== "") : ?>
                        <div class="alert alert-success"><?= $kontak_pesan; ?></div>
                    <?php endif; ?>
                    <form method="POST" action="#kontak">
                        <div class="form-group">
                            <label for="nama_pengirim">Nama Anda</label>
                            <input type="text" id="nama_pengirim" name="nama_pengirim" required placeholder="Nama lengkap">
                        </div>
                        <div class="form-group">
                            <label for="email_pengirim">Email</label>
                            <input type="email" id="email_pengirim" name="email_pengirim" required placeholder="nama@email.com">
                        </div>
                        <div class="form-group">
                            <label for="isi_pesan">Pesan</label>
                            <textarea id="isi_pesan" name="isi_pesan" rows="3" required placeholder="Tulis pertanyaan atau keperluan Anda"></textarea>
                        </div>
                        <button type="submit" name="kirim_kontak" class="btn btn-teal">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <footer class="footer">
        &copy; <?= date('Y'); ?> SMK Mutiara Indah 2. Sistem Informasi Profil &amp; PPDB.
    </footer>

    <script>
    function toggleVmDetail(tipe) {
        const visiBox = document.getElementById('vm-detail-visi');
        const misiBox = document.getElementById('vm-detail-misi');

        if (tipe === 'visi') {
            const showVisi = visiBox.style.display === 'none';
            visiBox.style.display = showVisi ? 'block' : 'none';
            misiBox.style.display = 'none';
        } else if (tipe === 'misi') {
            const showMisi = misiBox.style.display === 'none';
            misiBox.style.display = showMisi ? 'block' : 'none';
            visiBox.style.display = 'none';
        }
    }
    </script>
</body>
</html>
