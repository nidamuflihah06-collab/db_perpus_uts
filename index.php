<?php
require_once __DIR__ . '/models/Auth.php';
require_once __DIR__ . '/models/Authorization.php';
require_once __DIR__ . '/models/Kategori.php';
require_once __DIR__ . '/models/Buku.php';

$auth = new Auth();
$pesanError = '';
$pesanSukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_login'])) {
    $uname = $_POST['username'] ?? '';
    $pass  = $_POST['password'] ?? '';
    if ($auth->login($uname, $pass)) {
        header("Location: index.php?pesan=login_ok");
        exit;
    } else {
        $pesanError = "Username atau password salah.";
    }
}

if (isset($_GET['logout'])) {
    $auth->logout();
    header("Location: index.php?pesan=logout_ok");
    exit;
}

$userAktif = $auth->currentUser();
$roleAktif = $auth->currentRole();
$authz     = new Authorization($roleAktif);

$katModel  = new Kategori();
$bukuModel = new Buku();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_kategori'])) {
    if (!$authz->canManageData()) {
        $pesanError = "Akses ditolak: hanya Admin/Pustakawan yang boleh menambah kategori.";
    } else {
        $namaKat = trim($_POST['nama_kategori'] ?? '');
        $rakLok  = trim($_POST['rak_lokasi'] ?? '');
        if ($namaKat !== '' && $rakLok !== '') {
            $katModel->tambahKategori($namaKat, $rakLok);
            header("Location: index.php?pesan=kategori_ok");
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_buku'])) {
    if (!$authz->canManageData()) {
        $pesanError = "Akses ditolak: hanya Admin/Pustakawan yang boleh menambah buku.";
    } else {
        $kode  = trim($_POST['kode_buku'] ?? '');
        $judul = trim($_POST['judul_buku'] ?? '');
        $pen   = trim($_POST['penulis'] ?? '');
        $stok  = (int) ($_POST['stok'] ?? 0);
        $idKat = (int) ($_POST['id_kategori'] ?? 0);
        if ($kode !== '' && $judul !== '' && $pen !== '' && $idKat > 0) {
            $bukuModel->tambahBuku($kode, $judul, $pen, $stok, $idKat);
            header("Location: index.php?pesan=buku_ok");
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_buku'])) {
    if (!$authz->canManageData()) {
        $pesanError = "Akses ditolak: hanya Admin/Pustakawan yang boleh mengubah buku.";
    } else {
        $id    = (int) ($_POST['id_buku'] ?? 0);
        $kode  = trim($_POST['kode_buku'] ?? '');
        $judul = trim($_POST['judul_buku'] ?? '');
        $pen   = trim($_POST['penulis'] ?? '');
        $stok  = (int) ($_POST['stok'] ?? 0);
        $idKat = (int) ($_POST['id_kategori'] ?? 0);
        if ($id > 0 && $kode !== '' && $judul !== '' && $pen !== '' && $idKat > 0) {
            $bukuModel->updateBuku($id, $kode, $judul, $pen, $stok, $idKat);
            header("Location: index.php?pesan=update_ok");
            exit;
        }
    }
}

if (isset($_GET['hapus'])) {
    if (!$authz->canDeleteData()) {
        $pesanError = "Akses ditolak: hanya Admin yang boleh menghapus data buku.";
    } else {
        $idHapus = (int) $_GET['hapus'];
        if ($idHapus > 0) {
            $bukuModel->hapusBuku($idHapus);
            header("Location: index.php?pesan=hapus_ok");
            exit;
        }
    }
}

$editData = null;
if (isset($_GET['edit']) && $authz->canManageData()) {
    $editData = $bukuModel->cariBukuById((int) $_GET['edit']);
}

$kataKunci = trim($_GET['q'] ?? '');
$dataBuku  = $kataKunci !== '' ? $bukuModel->cariBuku($kataKunci) : $bukuModel->ambilSemuaBuku();
$dataKat   = $katModel->ambilSemuaKategori();
$listKat   = [];
if ($dataKat) {
    while ($k = $dataKat->fetch_assoc()) {
        $listKat[] = $k;
    }
}

$mapPesan = [
    'login_ok'    => 'Berhasil masuk ke akun.',
    'logout_ok'   => 'Kamu sudah keluar dari sesi.',
    'kategori_ok' => 'Kategori baru berhasil ditambahkan.',
    'buku_ok'     => 'Judul buku baru berhasil disimpan.',
    'update_ok'   => 'Data buku berhasil diperbarui.',
    'hapus_ok'    => 'Data buku berhasil dihapus.',
];
if (isset($_GET['pesan'], $mapPesan[$_GET['pesan']])) {
    $pesanSukses = $mapPesan[$_GET['pesan']];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Baca &amp; Katalog — UTS PBO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-pastel: #fdf6f9;
            --card-lilac: #f4effd;
            --card-rose: #fdeef4;
            --accent-berry: #b5659d;
            --accent-lilac: #8b6fd4;
        }
        body {
            background: linear-gradient(135deg, #fdf6f9 0%, #f2f5ff 100%);
            min-height: 100vh;
            color: #3a3247;
        }
        .pastel-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #f0e4f7;
            border-radius: 20px;
            box-shadow: 0 10px 28px rgba(155, 126, 189, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .pastel-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(155, 126, 189, 0.13);
        }
        .stat-lavender { background: var(--card-lilac); border-radius: 16px; }
        .stat-rose { background: var(--card-rose); border-radius: 16px; }
        .btn-pastel {
            background: linear-gradient(135deg, #c782b8, #9c7ae0);
            color: #fff;
            border: none;
            border-radius: 12px;
            transition: transform 0.18s ease, opacity 0.18s ease;
        }
        .btn-pastel:hover {
            color: #fff;
            transform: scale(1.02);
            opacity: 0.95;
        }
        @keyframes floatSoft {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        @keyframes popIn {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .float-soft { animation: floatSoft 3.4s ease-in-out infinite; }
        .pop-in { animation: popIn 0.35s ease both; }
    </style>
</head>
<body>
<div class="container py-4 py-md-5">
    <div class="pastel-card p-4 mb-4 pop-in">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 fw-bold mb-1">
                    <span class="float-soft d-inline-block">📚</span> Sistem Data Buku &amp; Kategori Perpustakaan
                </h1>
                <p class="text-muted small mb-0">
                    PHP Native OOP &bull; MySQL &bull; Authentication &amp; Authorization
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge rounded-pill px-3 py-2 bg-light text-dark border">
                    Role: <strong><?= htmlspecialchars(Authorization::formatRole($roleAktif)) ?></strong>
                </span>
                <?php if ($userAktif): ?>
                    <span class="small text-muted">Halo, <strong><?= htmlspecialchars($userAktif['nama_lengkap']) ?></strong></span>
                    <a href="index.php?logout=1" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Logout</a>
                <?php else: ?>
                    <button class="btn btn-sm btn-pastel px-3" data-bs-toggle="collapse" data-bs-target="#formLoginBox">
                        Login Akun
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!$userAktif): ?>
            <div class="collapse <?= $pesanError !== '' ? 'show' : '' ?> mt-3 pt-3 border-top" id="formLoginBox">
                <form method="POST" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Username</label>
                        <input type="text" name="username" class="form-control form-control-sm" placeholder="admin atau anggota" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Password</label>
                        <input type="password" name="password" class="form-control form-control-sm" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="aksi_login" class="btn btn-sm btn-pastel w-100">Masuk</button>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Demo akun: <code>admin</code> / <code>admin123</code> atau <code>anggota</code> / <code>anggota123</code>.</small>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($pesanSukses !== ''): ?>
        <div class="alert alert-success border-0 rounded-4 pop-in"><?= htmlspecialchars($pesanSukses) ?></div>
    <?php endif; ?>
    <?php if ($pesanError !== ''): ?>
        <div class="alert alert-danger border-0 rounded-4 pop-in"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4 pop-in">
        <div class="col-sm-6">
            <div class="stat-lavender p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Jumlah Judul Buku</div>
                    <div class="fs-2 fw-bold mt-1"><?= $dataBuku ? (int) $dataBuku->num_rows : 0 ?> <span class="fs-6 fw-normal text-muted">judul</span></div>
                </div>
                <div class="fs-2 float-soft">📖</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="stat-rose p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Kategori &amp; Rak Aktif</div>
                    <div class="fs-2 fw-bold mt-1"><?= count($listKat) ?> <span class="fs-6 fw-normal text-muted">kategori</span></div>
                </div>
                <div class="fs-2 float-soft">🌸</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if ($authz->canManageData()): ?>
            <div class="col-lg-4">
                <div class="pastel-card p-4 mb-4 pop-in">
                    <h2 class="h6 fw-bold mb-3"><?= $editData ? '✏️ Edit Data Buku' : '➕ Tambah Judul Buku' ?></h2>
                    <form method="POST">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id_buku" value="<?= (int) $editData['id_buku'] ?>">
                        <?php endif; ?>
                        <div class="mb-2">
                            <label class="form-label small">Kode Buku</label>
                            <input type="text" name="kode_buku" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($editData['kode_buku'] ?? '') ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Judul Buku</label>
                            <input type="text" name="judul_buku" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($editData['judul_buku'] ?? '') ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Penulis</label>
                            <input type="text" name="penulis" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($editData['penulis'] ?? '') ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Stok</label>
                            <input type="number" min="0" name="stok" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($editData['stok'] ?? '1') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Kategori</label>
                            <select name="id_kategori" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($listKat as $kat): ?>
                                    <?php $selected = ((int) ($editData['id_kategori'] ?? 0) === (int) $kat['id_kategori']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $kat['id_kategori'] ?>" <?= $selected ?>>
                                        <?= htmlspecialchars($kat['nama_kategori']) ?> (<?= htmlspecialchars($kat['rak_lokasi']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if ($editData): ?>
                                <button type="submit" name="update_buku" class="btn btn-sm btn-pastel flex-grow-1">Simpan Perubahan</button>
                                <a href="index.php" class="btn btn-sm btn-outline-secondary">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="simpan_buku" class="btn btn-sm btn-pastel w-100">Simpan Buku</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="pastel-card p-4 pop-in">
                    <h2 class="h6 fw-bold mb-3">🏷️ Tambah Kategori</h2>
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label small">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Lokasi Rak</label>
                            <input type="text" name="rak_lokasi" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" name="simpan_kategori" class="btn btn-sm btn-pastel w-100">Simpan Kategori</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="<?= $authz->canManageData() ? 'col-lg-8' : 'col-12' ?>">
            <div class="pastel-card p-4 pop-in">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h6 fw-bold mb-0">📋 Katalog Buku</h2>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control form-control-sm"
                               placeholder="Cari judul / penulis / kategori..." value="<?= htmlspecialchars($kataKunci) ?>">
                        <button type="submit" class="btn btn-sm btn-pastel px-3">Cari</button>
                        <?php if ($kataKunci !== ''): ?>
                            <a href="index.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Judul &amp; Penulis</th>
                                <th>Kategori &amp; Rak</th>
                                <th>Status Stok</th>
                                <?php if ($authz->canManageData() || $authz->canDeleteData()): ?>
                                    <th class="text-end">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($dataBuku && $dataBuku->num_rows > 0): ?>
                                <?php while ($row = $dataBuku->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($row['kode_buku']) ?></td>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($row['judul_buku']) ?></div>
                                            <div class="text-muted"><?= htmlspecialchars($row['penulis']) ?></div>
                                        </td>
                                        <td>
                                            <div><?= htmlspecialchars($row['nama_kategori']) ?></div>
                                            <div class="text-muted"><?= htmlspecialchars($row['rak_lokasi']) ?></div>
                                        </td>
                                        <td><?= Buku::labelStok((int) $row['stok']) ?></td>
                                        <?php if ($authz->canManageData() || $authz->canDeleteData()): ?>
                                            <td class="text-end text-nowrap">
                                                <?php if ($authz->canManageData()): ?>
                                                    <a href="index.php?edit=<?= (int) $row['id_buku'] ?>" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                                                <?php endif; ?>
                                                <?php if ($authz->canDeleteData()): ?>
                                                    <a href="index.php?hapus=<?= (int) $row['id_buku'] ?>"
                                                       class="btn btn-sm btn-outline-danger py-0 px-2"
                                                       onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data buku yang cocok.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>