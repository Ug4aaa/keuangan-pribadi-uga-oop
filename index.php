<?php
session_start();
require_once 'Keuangan.php';

// Inisialisasi session jika belum ada
if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}

// Reset data jika tombol reset ditekan
if (isset($_GET['aksi']) && $_GET['aksi'] == 'reset') {
    $_SESSION['transaksi'] = [];
    header("Location: index.php");
    exit;
}

// Instansiasi Object dari class Keuangan
$dompet = new Keuangan($_SESSION['transaksi']);
$notifikasi = null;

// Proses form saat tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $ket      = $_POST['keterangan'];
    $nominal  = $_POST['nominal'];
    $jenis    = $_POST['jenis'];
    $kategori = $_POST['kategori'];

    $notifikasi = $dompet->tambahTransaksi($ket, $nominal, $jenis, $kategori);

    // Perbarui data di session jika berhasil
    if ($notifikasi['status']) {
        $_SESSION['transaksi'] = $dompet->getSemuaTransaksi();
    }
}

$totalMasuk   = $dompet->hitungTotal('masuk');
$totalKeluar  = $dompet->hitungTotal('keluar');
$saldoAkhir   = $dompet->hitungSaldoAkhir();
$statusDompet = $dompet->cekStatusKeuangan();
$listData     = $dompet->getSemuaTransaksi();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Keuangan Pribadi</title>
    <!-- Font Google: Plus Jakarta Sans agar terlihat modern -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            /* Background gradasi pastel soft & aesthetic */
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 50%, #e0f2fe 100%);
            background-attachment: fixed;
            color: #1e293b;
        }

        /* Efek kartu semi-transparan (Glassmorphism) */
        .card-aesthetic {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.08);
            transition: transform 0.2s ease;
        }

        .card-aesthetic:hover {
            transform: translateY(-2px);
        }

        .card-header-custom {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            padding: 1rem 1.25rem;
            font-weight: 700;
            color: #334155;
        }

        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.6rem 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            border-color: #6366f1;
        }

        .btn-simpan {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 10px;
            padding: 0.65rem;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .btn-simpan:hover {
            opacity: 0.92;
        }

        .table thead th {
            background-color: rgba(241, 245, 249, 0.7);
            color: #475569;
            font-weight: 600;
            border-bottom: none;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">Manajemen Keuangan Pribadi</h2>
            <p class="text-secondary mb-0">Catatan Pemasukan & Pengeluaran Harian</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="index.php?aksi=reset" class="btn btn-light text-danger fw-semibold shadow-sm rounded-3 px-3" onclick="return confirm('Yakin ingin menghapus semua catatan?')">
                Reset Data
            </a>
        </div>
    </div>

    <!-- Ringkasan Saldo -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-aesthetic h-100">
                <div class="card-body p-4">
                    <span class="text-muted small fw-semibold text-uppercase">Total Pemasukan</span>
                    <h3 class="text-success fw-bold mt-2 mb-0">Rp <?= number_format($totalMasuk, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-aesthetic h-100">
                <div class="card-body p-4">
                    <span class="text-muted small fw-semibold text-uppercase">Total Pengeluaran</span>
                    <h3 class="text-danger fw-bold mt-2 mb-0">Rp <?= number_format($totalKeluar, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-aesthetic h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-semibold text-uppercase">Sisa Saldo</span>
                        <span class="badge rounded-pill bg-<?= $statusDompet[1] ?>"><?= $statusDompet[0] ?></span>
                    </div>
                    <h3 class="text-dark fw-bold mt-2 mb-0">Rp <?= number_format($saldoAkhir, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Pesan Validasi -->
    <?php if ($notifikasi): ?>
        <div class="alert alert-<?= $notifikasi['status'] ? 'success' : 'danger' ?> border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
            <?= $notifikasi['pesan'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input Transaksi -->
        <div class="col-md-4">
            <div class="card card-aesthetic">
                <div class="card-header-custom">
                    Tambah Catatan Baru
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Jenis Transaksi</label>
                            <select name="jenis" class="form-select" required>
                                <option value="masuk">Pemasukan (+)</option>
                                <option value="keluar">Pengeluaran (-)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Gaji/Uang Saku">Gaji / Uang Saku</option>
                                <option value="Makan">Makan & Minum</option>
                                <option value="Transportasi">Transportasi</option>
                                <option value="Belanja">Belanja</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Beli kopi susu" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Nominal (Rp)</label>
                            <input type="number" name="nominal" class="form-control" placeholder="Contoh: 25000" required>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-primary btn-simpan w-100">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Output Riwayat Transaksi -->
        <div class="col-md-8">
            <div class="card card-aesthetic">
                <div class="card-header-custom">
                    Riwayat Transaksi
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Waktu</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($listData)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            Belum ada catatan transaksi. Silakan isi form di samping.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php 
                                    $no = 1;
                                    foreach ($listData as $row): 
                                    ?>
                                        <tr>
                                            <td class="ps-4"><?= $no++ ?></td>
                                            <td><small class="text-muted"><?= $row['tanggal'] ?></small></td>
                                            <td>
                                                <div class="fw-semibold text-dark"><?= $row['keterangan'] ?></div>
                                                <small class="text-muted"><?= $row['catatan'] ?></small>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?= $row['kategori'] ?></span></td>
                                            <td>
                                                <?php if ($row['jenis'] == 'masuk'): ?>
                                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Masuk</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Keluar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4 fw-bold <?= $row['jenis'] == 'masuk' ? 'text-success' : 'text-danger' ?>">
                                                <?= $row['jenis'] == 'masuk' ? '+' : '-' ?> Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>