<?php
require_once __DIR__ . '/classes/Laundry.php';
session_start();

// Ambil objek Laundry dari session (disimpan dalam bentuk serialize)
$laundry = isset($_SESSION['laundry']) ? unserialize($_SESSION['laundry']) : new Laundry();
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    switch ($aksi) {
        case 'tambah':
            $nama    = $_POST['nama'] ?? '';
            $layanan = $_POST['layanan'] ?? '';
            $berat   = $_POST['berat'] ?? '';
            $errors  = $laundry->validasi($nama, $layanan, $berat);
            if (empty($errors)) {
                $laundry->tambah($nama, $layanan, (float)$berat);
            }
            break;
        case 'status':
            $laundry->ubahStatus((int)$_POST['id']);
            break;
        case 'hapus':
            $laundry->hapus((int)$_POST['id']);
            break;
    }
    $_SESSION['laundry'] = serialize($laundry);
}

function rupiah(float $n): string { return "Rp " . number_format($n, 0, ',', '.'); }

function warnaStatus(string $s): string
{
    switch ($s) {
        case "Diterima": return "secondary";
        case "Diproses": return "warning";
        case "Selesai":  return "success";
        default:         return "primary";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-1">Sistem Manajemen Laundry</h2>
    <p class="text-muted">UAS Pemrograman Web 2 - NIM 701250075</p>

    <!-- INPUT -->
    <div class="card mb-4">
        <div class="card-header">Tambah Pesanan</div>
        <div class="card-body">
            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
            <form method="post" class="row g-3">
                <input type="hidden" name="aksi" value="tambah">
                <div class="col-md-4">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Layanan</label>
                    <select name="layanan" class="form-select">
                        <option>Cuci Kering</option>
                        <option>Cuci Setrika</option>
                        <option>Setrika Saja</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Berat (kg)</label>
                    <input type="number" step="0.1" name="berat" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Simpan</button>
                </div>
            </form>
            <small class="text-muted">Tarif/kg: Cuci Kering 5.000, Cuci Setrika 7.000, Setrika Saja 4.000. Diskon 10% untuk 5 kg ke atas.</small>
        </div>
    </div>

    <!-- OUTPUT -->
    <div class="card">
        <div class="card-header">Daftar Pesanan</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>No</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th>
                        <th>Diskon</th><th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($laundry->getSemua() as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p->getNama()) ?></td>
                        <td><?= $p->getLayanan() ?></td>
                        <td><?= $p->getBerat() ?> kg</td>
                        <td><?= rupiah($p->hitungDiskon()) ?></td>
                        <td><?= rupiah($p->hitungTotal()) ?></td>
                        <td><span class="badge bg-<?= warnaStatus($p->getStatus()) ?>"><?= $p->getStatus() ?></span></td>
                        <td>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="id" value="<?= $p->getId() ?>">
                                <?php if ($p->getStatus() !== "Diambil"): ?>
                                    <button name="aksi" value="status" class="btn btn-sm btn-success">Proses</button>
                                <?php endif; ?>
                                <button name="aksi" value="hapus" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus pesanan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($no === 1): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada pesanan.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-end">
            <strong>Total Pendapatan: <?= rupiah($laundry->totalPendapatan()) ?></strong>
        </div>
    </div>
</div>
</body>
</html>
