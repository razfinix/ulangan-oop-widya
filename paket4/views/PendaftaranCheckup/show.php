<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$pendaftaran = is_array($pendaftaran ?? null) ? $pendaftaran : [];
$status = $pendaftaran['status'] ?? 'Menunggu';
$statusClass = match($status) { 'Menunggu'=>'warning', 'Disetujui'=>'success', 'Ditolak'=>'danger', default=>'secondary' };
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<h4 class="fw-bold">Detail Pendaftaran #<?= (int)($pendaftaran['idpendaftaran']??0) ?></h4>
<a href="index.php?module=pendaftarancheckup&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
<div class="detail-card p-4">
<table class="table table-borderless">
<tr><th width="160">Pasien</th><td class="fw-semibold"><?= $e($pendaftaran['namapasien']??'') ?></td></tr>
<tr><th>No HP</th><td><?= $e($pendaftaran['nohp']??'-') ?></td></tr>
<tr><th>Dokter</th><td><?= $e($pendaftaran['namadokter']??'') ?> (<?= $e($pendaftaran['spesialis']??'') ?>)</td></tr>
<tr><th>Jadwal</th><td><?= $e($pendaftaran['haripraktik']??'') ?> <?= $e(substr($pendaftaran['jam_mulai']??'',0,5)) ?>-<?= $e(substr($pendaftaran['jam_selesai']??'',0,5)) ?></td></tr>
<tr><th>Tanggal Periksa</th><td><?= $e(date('d-m-Y', strtotime($pendaftaran['tanggalperiksa']??''))) ?></td></tr>
<tr><th>Keluhan</th><td><?= nl2br($e($pendaftaran['keluhan']??'')) ?></td></tr>
<tr><th>Status</th><td><span class="badge bg-<?= $statusClass ?>"><?= $e($status) ?></span></td></tr>
<?php if (!empty($pendaftaran['catatanadmin'])): ?>
<tr><th>Catatan Admin</th><td><?= nl2br($e($pendaftaran['catatanadmin'])) ?></td></tr>
<?php endif; ?>
<?php if (!empty($pendaftaran['idkunjungan'])): ?>
<tr><th>ID Kunjungan</th><td>#<?= (int)$pendaftaran['idkunjungan'] ?></td></tr>
<?php endif; ?>
</table>
<?php if ($status === 'Menunggu'): ?>
<div class="d-flex gap-2 mt-3">
<form method="POST" action="index.php?module=pendaftarancheckup&action=approve" onsubmit="return confirm('Setujui?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)($pendaftaran['idpendaftaran']??0) ?>">
<button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Setujui</button>
</form>
<form method="POST" action="index.php?module=pendaftarancheckup&action=reject" onsubmit="return confirm('Tolak?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)($pendaftaran['idpendaftaran']??0) ?>">
<button class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Tolak</button>
</form>
</div>
<?php endif; ?>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
