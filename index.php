<?php
require_once 'models/Kategori.php';
require_once 'models/Buku.php';

$kategoriObj = new Kategori();
$bukuObj = new Buku();

if (isset($_POST['simpan_kategori'])) {
    $kategoriObj->tambahKategori($_POST['nama_kategori'], $_POST['rak_lokasi']);
    header("Location: index.php?pesan=kategori_ok");
    exit;
}

if (isset($_POST['simpan_buku'])) {
    $bukuObj->tambahBuku($_POST['kode_buku'], $_POST['judul_buku'], $_POST['penulis'], $_POST['stok'], $_POST['id_kategori']);
    header("Location: index.php?pesan=buku_ok");
    exit;
}

if (isset($_POST['update_buku'])) {
    $bukuObj->updateBuku(
        $_POST['id_buku'],
        $_POST['kode_buku'],
        $_POST['judul_buku'],
        $_POST['penulis'],
        $_POST['stok'],
        $_POST['id_kategori']
    );
    header("Location: index.php?pesan=update_ok");
    exit;
}

if (isset($_GET['hapus'])) {
    $bukuObj->hapusBuku($_GET['hapus']);
    header("Location: index.php?pesan=hapus_ok");
    exit;
}

$bukuEdit = null;
if (isset($_GET['edit'])) {
    $bukuEdit = $bukuObj->cariBukuById($_GET['edit']);
}

$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$dataKategori = $kategoriObj->ambilSemuaKategori();
$dataBuku = ($keyword !== '') ? $bukuObj->cariBuku($keyword) : $bukuObj->ambilSemuaBuku();

$pesan = $_GET['pesan'] ?? '';
$notifikasi = [
    'kategori_ok' => 'Kategori baru berhasil ditambahkan.',
    'buku_ok'     => 'Koleksi buku baru berhasil disimpan.',
    'update_ok'   => 'Perubahan data buku sudah disimpan.',
    'hapus_ok'    => 'Data buku telah dihapus dari daftar.'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Baca & Katalog - UTS PBO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-soft: #fdf8fb;
            --card-bg: rgba(255, 255, 255, 0.92);
            --rose-soft: #f4d9e6;
            --lavender-soft: #e6def8;
            --mint-soft: #d9f2e8;
            --peach-soft: #fce5d6;
            --accent-plum: #7c5dfa;
            --accent-rose: #d95d9b;
            --text-main: #332e3c;
            --text-muted: #7a7289;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 10%, var(--lavender-soft) 0%, transparent 45%),
                radial-gradient(circle at 90% 15%, var(--rose-soft) 0%, transparent 42%),
                radial-gradient(circle at 80% 85%, var(--mint-soft) 0%, transparent 45%),
                var(--bg-soft);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Quicksand', sans-serif;
        }

        /* Animasi Keyframes */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-7px) rotate(4deg); }
        }

        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(6px) rotate(-5deg); }
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: translateY(16px) scale(0.97);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes wiggleCute {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-6deg) scale(1.04); }
            75% { transform: rotate(6deg) scale(1.04); }
        }

        .anim-pop {
            animation: popIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .float-emoji {
            display: inline-block;
            animation: floatSlow 3.4s ease-in-out infinite;
        }

        .float-emoji-alt {
            display: inline-block;
            animation: floatReverse 3.8s ease-in-out infinite;
        }

        .hero-banner {
            background: linear-gradient(120deg, #8b6eff 0%, #d96b9e 55%, #f4978e 100%);
            border-radius: 28px;
            color: #fff;
            padding: 28px 32px;
            box-shadow: 0 14px 34px rgba(139, 110, 255, 0.22);
            position: relative;
        }

        .soft-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            box-shadow: 0 10px 28px rgba(124, 93, 250, 0.07);
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .soft-card:hover {
            box-shadow: 0 14px 32px rgba(124, 93, 250, 0.11);
        }

        .stat-pill {
            border-radius: 22px;
            padding: 18px 22px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-pill:hover {
            transform: translateY(-4px) scale(1.01);
        }

        .stat-lavender {
            background: linear-gradient(135deg, #f3efff, #e6def8);
        }

        .stat-rose {
            background: linear-gradient(135deg, #fff0f6, #f8d9e8);
        }

        .form-control, .form-select {
            border-radius: 14px;
            border: 1.5px solid #e7e2f3;
            padding: 10px 14px;
            background-color: #fcfbfe;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-plum);
            box-shadow: 0 0 0 4px rgba(124, 93, 250, 0.12);
            background-color: #fff;
            transform: translateY(-1px);
        }

        .btn-soft-primary {
            background: linear-gradient(135deg, #7c5dfa, #9f67ff);
            border: none;
            color: #fff;
            border-radius: 14px;
            padding: 10px 16px;
            font-weight: 600;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
        }

        .btn-soft-primary:hover {
            transform: translateY(-2px) scale(1.01);
            opacity: 0.96;
            color: #fff;
        }

        .btn-soft-primary:active {
            transform: scale(0.97);
        }

        .btn-soft-outline {
            border-radius: 14px;
            border: 1.5px solid #d5c8f8;
            color: #6b4de6;
            font-weight: 600;
            padding: 9px 14px;
            background: #faf8ff;
            transition: all 0.2s ease;
        }

        .btn-soft-outline:hover {
            background: #efe9fe;
            color: #5537d4;
            transform: translateY(-1px);
        }

        .book-item {
            background: #ffffff;
            border: 1.5px solid #f1ecf9;
            border-radius: 20px;
            padding: 16px 20px;
            opacity: 0;
            animation: popIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: calc(var(--i, 0) * 70ms);
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .book-item:hover {
            transform: translateY(-3px) scale(1.006);
            border-color: #d8c8fa;
            box-shadow: 0 10px 24px rgba(124, 93, 250, 0.1);
        }

        .kode-tag, .kat-tag {
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .kode-tag:hover, .kat-tag:hover {
            animation: wiggleCute 0.45s ease;
        }

        .kode-tag {
            background-color: #f3efff;
            color: #6d4aff;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .kat-tag {
            background-color: #fff0f6;
            color: #c94b88;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .alert-soft {
            border: none;
            border-radius: 18px;
            background: #e8f8f1;
            color: #1f6f50;
            font-weight: 500;
            animation: popIn 0.4s ease;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

<div class="container py-4 py-md-5">
    <!-- Header Luwes -->
    <!-- Header Luwes -->
    <div class="hero-banner anim-pop mb-4">
        <span class="badge rounded-pill bg-white text-dark bg-opacity-90 mb-2 px-3 py-2 fw-semibold">
            <span class="float-emoji">✨</span> Koleksi &amp; Rak Buku
        </span>
        <h1 class="fw-bold fs-2 mb-1">
            Katalog Buku &amp; Kategori <span class="float-emoji-alt">🎀</span>
        </h1>
        <p class="mb-0 text-white-50">Kelola koleksi bacaan, lokasi rak, pencarian cepat, dan pembaruan data</p>
    </div>
        <div class="text-md-end small bg-white bg-opacity-15 px-4 py-3 rounded-4">
            <div class="fw-semibold">Perpustakaan</div>
            <div class="text-white-75">Relasi Buku &amp; Kategori</div>
        </div>
    </div>

    <?php if (isset($notifikasi[$pesan])) : ?>
        <div class="alert alert-soft alert-dismissible fade show mb-4 px-4 py-3" role="alert">
            <span class="float-emoji me-1">🌷</span> <?= htmlspecialchars($notifikasi[$pesan]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Ringkasan Angka -->
    <div class="row g-3 mb-4 anim-pop" style="animation-delay: 80ms;">
        <div class="col-sm-6">
            <div class="stat-pill stat-lavender d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-medium">Jumlah Judul Buku</div>
                    <div class="fs-2 fw-bold text-dark mt-1">
                        <?= $dataBuku->num_rows; ?> <span class="fs-6 fw-normal text-muted">judul</span>
                    </div>
                </div>
                <div class="fs-2 float-emoji">📖</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="stat-pill stat-rose d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-medium">Kategori &amp; Rak Aktif</div>
                    <div class="fs-2 fw-bold text-dark mt-1">
                        <?= $dataKategori->num_rows; ?> <span class="fs-6 fw-normal text-muted">kategori</span>
                    </div>
                </div>
                <div class="fs-2 float-emoji-alt">🌸</div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Kolom Kiri: Form Tambah/Edit Buku & Tambah Kategori -->
        <div class="col-lg-4 anim-pop" style="animation-delay: 140ms;">
            <div class="soft-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <?= $bukuEdit ? '✏️ Ubah Data Buku' : '✨ Input Buku Baru'; ?>
                    </h5>
                    <?php if ($bukuEdit) : ?>
                        <a href="index.php" class="small text-decoration-none fw-semibold" style="color: var(--accent-rose);">Batalkan</a>
                    <?php endif; ?>
                </div>

                <form method="POST">
                    <?php if ($bukuEdit) : ?>
                        <input type="hidden" name="id_buku" value="<?= $bukuEdit['id_buku']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Kode Buku</label>
                        <input type="text" name="kode_buku" class="form-control" placeholder="Misal: BK-003"
                               value="<?= $bukuEdit ? htmlspecialchars($bukuEdit['kode_buku']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control" placeholder="Judul lengkap buku..."
                               value="<?= $bukuEdit ? htmlspecialchars($bukuEdit['judul_buku']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Penulis</label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama penulis..."
                               value="<?= $bukuEdit ? htmlspecialchars($bukuEdit['penulis']) : ''; ?>" required>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-5">
                            <label class="form-label small fw-semibold text-muted">Stok</label>
                            <input type="number" name="stok" class="form-control" min="0"
                                   value="<?= $bukuEdit ? (int)$bukuEdit['stok'] : 1; ?>" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold text-muted">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <?php foreach ($dataKategori as $kat) : ?>
                                    <?php $selected = ($bukuEdit && $bukuEdit['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= $selected; ?>>
                                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <?php if ($bukuEdit) : ?>
                        <button type="submit" name="update_buku" class="btn btn-warning w-100 rounded-4 py-2 fw-semibold">
                            Simpan Perubahan
                        </button>
                    <?php else : ?>
                        <button type="submit" name="simpan_buku" class="btn btn-soft-primary w-100">
                            + Masukkan ke Koleksi
                        </button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="soft-card p-4">
                <h5 class="fw-bold mb-3">🏷️ Tambah Kategori</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Misal: Desain &amp; Kreatif" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Posisi Rak</label>
                        <input type="text" name="rak_lokasi" class="form-control" placeholder="Misal: Rak D-01" required>
                    </div>
                    <button type="submit" name="simpan_kategori" class="btn btn-soft-outline w-100">
                        + Tambah Kategori
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Pencarian & Daftar Buku Berbentuk Kartu Luwes -->
        <div class="col-lg-8 anim-pop" style="animation-delay: 200ms;">
            <div class="soft-card p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <div>
                        <h5 class="fw-bold mb-0">🌷 Daftar Koleksi Buku</h5>
                        <small class="text-muted">Terhubung dengan kategori &amp; letak rak</small>
                    </div>

                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="cari" class="form-control form-control-sm"
                               style="min-width: 190px;"
                               placeholder="Cari judul, penulis, kategori..."
                               value="<?= htmlspecialchars($keyword); ?>">
                        <button type="submit" class="btn btn-sm btn-soft-primary px-3">Cari</button>
                        <?php if ($keyword !== '') : ?>
                            <a href="index.php" class="btn btn-sm btn-light border rounded-3 px-2 d-flex align-items-center">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if ($dataBuku->num_rows > 0) : ?>
                    <div class="d-flex flex-column gap-3">
                        <?php $idx = 0; ?>
                        <?php while ($row = $dataBuku->fetch_assoc()) : ?>
                            <div class="book-item d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"
                                 style="--i: <?= $idx++; ?>;">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="kode-tag"><?= htmlspecialchars($row['kode_buku']); ?></span>
                                        <span class="kat-tag"><?= htmlspecialchars($row['nama_kategori']); ?></span>
                                        <?= Buku::labelStok($row['stok']); ?>
                                    </div>
                                    <h6 class="fw-bold fs-6 mb-1"><?= htmlspecialchars($row['judul_buku']); ?></h6>
                                    <div class="small text-muted">
                                        Penulis: <span class="fw-medium text-dark"><?= htmlspecialchars($row['penulis']); ?></span>
                                        <span class="mx-2">&bull;</span>
                                        <span>📍 <?= htmlspecialchars($row['rak_lokasi']); ?></span>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 align-self-end align-self-md-center text-nowrap">
                                    <a href="?edit=<?= $row['id_buku']; ?>" class="btn btn-sm btn-light border rounded-3 px-3 fw-medium">
                                        Edit
                                    </a>
                                    <a href="?hapus=<?= $row['id_buku']; ?>"
                                       onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                       class="btn btn-sm btn-outline-danger rounded-3 px-3 fw-medium">
                                        Hapus
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else : ?>
                    <div class="text-center py-5 text-muted">
                        <div class="fs-2 mb-2 float-emoji">🍃</div>
                        <div class="fw-semibold">Belum ada buku yang cocok</div>
                        <div class="small">Coba kata kunci lain atau tambahkan koleksi baru di sebelah kiri.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>