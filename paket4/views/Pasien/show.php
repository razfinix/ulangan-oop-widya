<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$pasien = is_array($pasien ?? null) ? $pasien : [];
$riwayatKunjungan = is_array($riwayatKunjungan ?? null) ? $riwayatKunjungan : [];
$riwayatPendaftaran = is_array($riwayatPendaftaran ?? null) ? $riwayatPendaftaran : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Detail Pasien</h4></div>
<div class="d-flex gap-2">
<a href="index.php?module=pasien&action=edit&id=<?= (int)($pasien['idpasien'] ?? 0) ?>" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
<a href="index.php?module=pasien&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
</div>
<div class="detail-card p-4">
<div class="row">
<div class="col-md-3 text-center">
<?php if (!empty($pasien['foto'])): ?>
<img src="assets/images/pasien/<?= $e($pasien['foto']) ?>" class="img-fluid rounded" style="max-height:160px" alt="">
<?php else: ?><i class="bi bi-person-circle text-secondary" style="font-size:5rem"></i><?php endif; ?>
</div>
<div class="col-md-9">
<table class="table table-borderless mb-0">
<tr><th width="120">Nama</th><td class="fw-semibold"><?= $e($pasien['namapasien'] ?? '') ?></td></tr>
<tr><th>No HP</th><td><?= $e($pasien['nohp'] ?? '-') ?></td></tr>
<tr><th>Alamat</th><td><?= nl2br($e($pasien['alamat'] ?? '-')) ?></td></tr>
</table>
</div>
</div>
</div>
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Riwayat Kunjungan</h6>
<div class="table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>Tanggal</th><th>Dokter</th><th>Diagnosis</th><th>Total</th><th>Status</th></tr></thead>
<tbody>
<?php if (empty($riwayatKunjungan)): ?><tr><td colspan="5" class="text-center text-muted">Belum ada kunjungan</td></tr>
<?php else: foreach ($riwayatKunjungan as $k): ?>
<tr>
<td><?= $e(date('d-m-Y', strtotime($k['tanggalkunjungan'] ?? ''))) ?></td>
<td><?= $e($k['namadokter'] ?? '') ?></td>
<td><?= $e($k['diagnosis'] ?? '-') ?></td>
<td>Rp <?= number_format((int)($k['totalkunjungan'] ?? 0), 0, ',', '.') ?></td>
<td><span class="badge bg-<?= ($k['statuskunjungan'] ?? '') === 'Selesai' ? 'success' : 'warning' ?>"><?= $e($k['statuskunjungan'] ?? '') ?></span></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
