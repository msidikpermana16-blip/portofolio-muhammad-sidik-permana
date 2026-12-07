<?php
// ============================================================
// EDIT DATA DI BAWAH INI SAJA. Sisanya otomatis menyesuaikan.
// ============================================================
$profil = [
    'nama'      => 'Muhammad Sidik Permana S.Kom',
    'jabatan'   => 'Fresh Graduate',
    'foto'      => 'fotoprofile.jpeg', // taruh file foto.jpg di folder yang sama
    'email'     => 'msidikpermana16@gmail.com',
    'nama_logo' => 'SIDIK',
    // Lagu favorit: tampil di lencana berputar. Klik lencana untuk memutar / menjeda.
    // Taruh file lagu (mp3) di folder "musik".
    'lagu'      => [
        'judul' => 'One More Light',
        'artis' => 'Linkin Park',
        'file'  => 'musik/One More Light - Linkin Park.mp3',
    ],
    'tentang'   => 'Lulusan Sistem Informasi Universitas Bina Sarana Informatika dengan IPK 3,87/4,00 memiliki kompetensi utama dalam analisis dan perancangan sistem informasi. Terampil menganalisis kebutuhan pengguna, memetakan proses bisnis, serta merancang alur sistem melalui Flowchart dan diagram UML, termasuk Use Case Diagram, Activity Diagram, dan Class Diagram. Memiliki pola pikir logis, analitis, dan sistematis dalam mengidentifikasi permasalahan serta merumuskan kebutuhan sistem. Didukung pemahaman database dan kemampuan bekerja secara kolaboratif.',
    'pribadi'   => [
        'Tempat, Tanggal Lahir' => 'Jakarta, 16 July 2004',
        'Alamat'                => 'Depok, Jawa Barat',
        'Hobi'                  => 'Otomotif, gaming, olahraga, music',
        'Telepon'               => '0819-9499-3139',
    ],
    'keahlian'  => ['HTML', 'CSS', 'PHP', 'JavaScript', 'MySQL', 'UML','Mikrotik', 'Data entry', 'Data Analyst' , 'System Analyst' ],
    'pengalaman' => [
        ['periode' => 'September 2025 - Desember 2025', 'judul' => 'Arsip Aris dan Pranata Komputer', 'tempat' => 'Kantor Unit Pusat Kearsipan dan Kementerian Kehutanan', 'deskripsi' => 'Mengelola arsip kehutanan dan Membantu pengembangan fitur website internal perusahaan.'],
        ['periode' => 'November 2021 - Mei 2022', 'judul' => 'Teknisi Jaringan', 'tempat' => 'PT. Nastiti Karya Tekhnologi', 'deskripsi' => 'Melakukan penginstallan radio link di Base Transceiver Station (BTS) Tower yang memfasilitasi 
                                                                                                                                            komunikasi nirkabel antara peranti komunikasi dan jaringan operator.
                                                                                                                                            Melakukan installasi modem
                                                                                                                                            Melakukan commissioning tes.'],
    ],
    'pendidikan' => [
        ['periode' => '2022 - 2026', 'judul' => 'S1 Sistem Informasi', 'tempat' => 'Universitas Bina Sarana Informatika', 'deskripsi' => 'Fokus pada pemrograman web dan basis data.'],
        ['periode' => '2019 - 2022', 'judul' => 'SMK Jurusan TKJ', 'tempat' => 'SMK Taruna Bhakti', 'deskripsi' => 'Fokus pada komputer dan jaringan'],
    ],

    'galeri'    => [
        ['file' => 'galeri/Pengabdian Masyarakat.jpeg', 'kategori' => 'kuliah', 'judul' => 'Pengabdian Kepada Masyarakat', 'ket' => 'memberikan pemahaman tentang kewarganegaraan'],
        ['file' => 'galeri/Riset Tugas.jpeg', 'kategori' => 'kuliah', 'judul' => 'Riset Project Sistem Informasi ','ket' => 'Untuk memenuhi tugas pada mata kuliah analisa project sistem informasi'],
        ['file' => 'galeri/Presentasi projek.jpeg', 'kategori' => 'magang', 'judul' => 'Presentasi Project', 'ket' => 'Mempresentasikan hasil project pengembangan website internal kantor'],
        ['file' => 'galeri/hasil proyek.jpeg', 'kategori' => 'magang', 'judul' => 'Dokumentasi Penyerahan Hasil Project','ket' => 'Serah terima hasil project kepada pihak yang bersangkutan'],
    ],

     'sertifikat' => [
        ['file' => 'sertifikat/sertifikat IAII.jpeg', 'judul' => 'Sertifikat Profisiensi Pengetahuan Database Systems', 'penerbit' => 'Ikatan Ahli Informatika Indonesia',  'tahun' => '2023'],
        ['file' => 'sertifikat/BNSP.jpg', 'judul' => 'Sertifikat Kompetensi Analis Program', 'penerbit' => 'BADAN NASIONAL SERTIFIKASI PROFESI', 'tahun' => '2025'],
        ['file' => 'sertifikat/Sertifikat Magang.jpg', 'judul' => 'Sertifikat MAGANG', 'penerbit' => 'Kantor Unit Pusat Kearsipan dan Kementerian Kehutanan', 'tahun' => '2025'],
    ],

    'sosmed'    => [
        ['nama' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'url' => 'https://instagram.com/sdkprmna'],
        ['nama' => 'GitHub',    'icon' => 'fa-brands fa-github',    'url' => 'https://github.com/msidikpermana16-blip'],
        ['nama' => 'LinkedIn',  'icon' => 'fa-brands fa-linkedin',  'url' => 'https://linkedin.com/in/Muhammad sidik permana'],
        ['nama' => 'Email',     'icon' => 'fa-solid fa-envelope',   'url' => 'mailto:msidikpermana16@gmail.com'],
    ],
];

// Fungsi pengaman agar teks tampil aman di HTML
function e($teks) { return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8'); }

// Ambil tahun pertama dari teks periode, misal "2022 - 2026" menjadi "2022"
function tahun($periode) { return preg_match('/\d{4}/', $periode, $m) ? $m[0] : $periode; }

// Data turunan untuk tampilan
$laguAda     = file_exists($profil['lagu']['file']);
$teksLencana = 'NOW PLAYING • ' . mb_strtoupper($profil['lagu']['judul']) . ' - ' . mb_strtoupper($profil['lagu']['artis']) . ' • ';
while (mb_strlen($teksLencana) < 36) { $teksLencana .= $teksLencana; } // ulangi jika terlalu pendek
$sosmedHero = array_slice(array_filter($profil['sosmed'], function ($s) { return strpos($s['url'], 'mailto:') !== 0; }), 0, 4);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($profil['nama']) ?> | Portofolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-inner">
        <a href="#beranda" class="logo"><span class="logo-ikon">&#10022;</span> <?= e($profil['nama_logo']) ?></a>

        <nav id="menu">
            <a href="#tentang">Tentang</a>
            <a href="#pengalaman">Pengalaman</a>
            <a href="#pendidikan">Pendidikan</a>
            <a href="#galeri">Galeri</a>
            <a href="#sertifikat">Sertifikat</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <div class="nav-kanan">
            <a href="#kontak" class="cta">
                <span class="cta-panah"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="cta-pil">Hubungi Saya</span>
            </a>
            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<section id="beranda" class="hero">
    <div class="container hero-grid">

        <ul class="sosial-vertikal">
            <?php foreach ($sosmedHero as $s): ?>
                <li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener"><?= e(strtoupper($s['nama'])) ?></a></li>
            <?php endforeach; ?>
        </ul>

        <div class="hero-foto">
            <?php if (file_exists($profil['foto'])): ?>
                <img src="<?= e($profil['foto']) ?>" alt="Foto <?= e($profil['nama']) ?>">
            <?php else: ?>
                <div class="hero-foto-kosong"><i class="fa-solid fa-user"></i></div>
            <?php endif; ?>

            <?php if ($laguAda): ?>
                <audio id="lagu" src="<?= e($profil['lagu']['file']) ?>" loop preload="none"></audio>
            <?php endif; ?>
            <button type="button" class="lencana" id="lencana"
                    aria-label="Putar lagu favorit: <?= e($profil['lagu']['judul']) ?>"
                    title="<?= $laguAda ? 'Klik untuk memutar lagu favorit' : 'File lagu belum ditambahkan ke folder musik' ?>">
                <svg class="lencana-teks" viewBox="0 0 120 120" aria-hidden="true">
                    <defs><path id="lingkaran" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs>
                    <text><textPath href="#lingkaran" textLength="268" lengthAdjust="spacingAndGlyphs"><?= e($teksLencana) ?></textPath></text>
                </svg>
                <span class="lencana-ikon"><i class="fa-solid fa-play"></i></span>
            </button>
        </div>

        <div class="hero-teks">
            <p class="intro">Saya seorang <?= e($profil['jabatan']) ?> yang sedang mencari pengalaman di dunia tekhnologi.</p>
            <h1><span class="hak">&copy;</span><?= e($profil['nama']) ?></h1>
        </div>
    </div>

    <div class="marquee" aria-hidden="true">
        <div class="marquee-isi">
            <?php for ($i = 0; $i < 4; $i++): foreach ($profil['keahlian'] as $skill): ?>
                <span><?= e($skill) ?></span><span class="pemisah">&#10022;</span>
            <?php endforeach; endfor; ?>
        </div>
    </div>
</section>

<section id="tentang" class="section">
    <div class="container tentang-grid">
        <div>
            <p class="label">Tentang</p>
            <h2 class="judul-seksi">Tentang<br>Saya</h2>
            <p class="tentang"><?= e($profil['tentang']) ?></p>
        </div>
        <div class="kolom-kartu">
            <div class="kartu">
                <h3>Data Pribadi</h3>
                <ul class="list-data">
                    <?php foreach ($profil['pribadi'] as $label => $isi): ?>
                        <li><strong><?= e($label) ?></strong><span><?= e($isi) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="kartu">
                <h3>Keahlian</h3>
                <div class="tags">
                    <?php foreach ($profil['keahlian'] as $skill): ?>
                        <span class="tag"><?= e($skill) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pengalaman" class="section alt">
    <div class="container">
        <p class="label">Pengalaman</p>
        <h2 class="judul-seksi">Dibangun dari<br>Pengalaman</h2>
        <div class="tahun-grid">
            <?php foreach ($profil['pengalaman'] as $i => $item): ?>
                <div class="tahun-kartu<?= $i % 3 === 1 ? ' sorot' : '' ?>">
                    <span class="tahun"><?= e(tahun($item['periode'])) ?></span>
                    <div>
                        <span class="periode"><?= e($item['periode']) ?></span>
                        <h3><?= e($item['judul']) ?></h3>
                        <p class="tempat"><?= e($item['tempat']) ?></p>
                        <?php if ($item['deskripsi']): ?><p class="desk"><?= e($item['deskripsi']) ?></p><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="pendidikan" class="section">
    <div class="container">
        <p class="label">Pendidikan</p>
        <h2 class="judul-seksi">Perjalanan<br>Pendidikan</h2>
        <div class="tahun-grid">
            <?php foreach ($profil['pendidikan'] as $i => $item): ?>
                <div class="tahun-kartu<?= $i % 3 === 1 ? ' sorot' : '' ?>">
                    <span class="tahun"><?= e(tahun($item['periode'])) ?></span>
                    <div>
                        <span class="periode"><?= e($item['periode']) ?></span>
                        <h3><?= e($item['judul']) ?></h3>
                        <p class="tempat"><?= e($item['tempat']) ?></p>
                        <?php if ($item['deskripsi']): ?><p class="desk"><?= e($item['deskripsi']) ?></p><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="galeri" class="section alt">
    <div class="container">
        <p class="label">Galeri</p>
        <h2 class="judul-seksi">Momen Kuliah<br>&amp; Magang</h2>

        <div class="filter">
            <button class="filter-btn active" data-filter="semua">Semua</button>
            <button class="filter-btn" data-filter="kuliah"><i class="fa-solid fa-graduation-cap"></i> Kuliah</button>
            <button class="filter-btn" data-filter="magang"><i class="fa-solid fa-briefcase"></i> Magang</button>
        </div>

        <div class="galeri-grid">
            <?php foreach ($profil['galeri'] as $foto): ?>
                <figure class="galeri-item" data-kategori="<?= e($foto['kategori']) ?>" data-judul="<?= e($foto['judul']) ?>" data-ket="<?= e($foto['ket']) ?>">
                    <?php if (file_exists($foto['file'])): ?>
                        <img src="<?= e($foto['file']) ?>" alt="<?= e($foto['judul']) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="galeri-kosong"><i class="fa-regular fa-image"></i><small><?= e($foto['file']) ?></small></div>
                    <?php endif; ?>
                    <span class="badge <?= e($foto['kategori']) ?>"><?= e(ucfirst($foto['kategori'])) ?></span>
                    <figcaption>
                        <strong><?= e($foto['judul']) ?></strong>
                        <span><?= e($foto['ket']) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox: tampilan foto besar -->
<div id="lightbox" class="lightbox">
    <button class="lb-tutup" aria-label="Tutup">&times;</button>
    <button class="lb-nav lb-prev" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
    <figure>
        <img id="lb-img" src="" alt="">
        <figcaption id="lb-cap"></figcaption>
    </figure>
    <button class="lb-nav lb-next" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
</div>

<section id="sertifikat" class="section">
    <div class="container">
        <p class="label">Sertifikat</p>
        <h2 class="judul-seksi">Sertifikat<br></h2>

        <div class="sertifikat-grid">
            <?php foreach ($profil['sertifikat'] as $s):
                $ada    = file_exists($s['file']);
                $ext    = strtolower(pathinfo($s['file'], PATHINFO_EXTENSION));
                $gambar = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
            ?>
                <div class="sertifikat-card">
                    <div class="sertifikat-thumb">
                        <?php if ($ada && $gambar): ?>
                            <img src="<?= e($s['file']) ?>" alt="<?= e($s['judul']) ?>" loading="lazy">
                        <?php elseif ($ada && $ext === 'pdf'): ?>
                            <div class="sertifikat-ikon pdf"><i class="fa-solid fa-file-pdf"></i><small>PDF</small></div>
                        <?php else: ?>
                            <div class="sertifikat-ikon"><i class="fa-solid fa-certificate"></i><small><?= e($s['file']) ?></small></div>
                        <?php endif; ?>
                    </div>
                    <div class="sertifikat-info">
                        <h3><?= e($s['judul']) ?></h3>
                        <p><?= e($s['penerbit']) ?> &bull; <?= e($s['tahun']) ?></p>
                        <?php if ($ada): ?>
                            <a href="<?= e($s['file']) ?>" target="_blank" rel="noopener" class="btn-lihat">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Sertifikat
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="kontak" class="section kontak">
    <div class="container center">
        <p class="label">Kontak</p>
        <h2 class="judul-seksi">Mari<br>Terhubung</h2>
        <p class="tentang">Tertarik berkolaborasi atau sekadar menyapa? Hubungi saya lewat media sosial berikut.</p>
        <div class="sosmed">
            <?php foreach ($profil['sosmed'] as $s): ?>
                <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" class="sosmed-item">
                    <i class="<?= e($s['icon']) ?>"></i>
                    <span><?= e($s['nama']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer>
    <p>&copy; <?= date('Y') ?> <?= e($profil['nama']) ?>. </p>
</footer>

<script src="script.js"></script>
</body>
</html>
