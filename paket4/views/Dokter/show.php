<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$dokter = is_array($dokter ?? null) ? $dokter : [];
$riwayatJadwal = is_array($riwayatJadwal ?? null) ? $riwayatJadwal : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<h4 class="fw-bold">Detail Dokter</h4>
<div class="d-flex gap-2">
<a href="index.php?module=dokter&action=edit&id=<?= (int)($dokter['iddokter']??0) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
<a href="index.php?module=dokter&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
</div>
<div class="detail-card p-4">
<div class="row">
<div class="col-md-3 text-center">
<?php if (!empty($dokter['foto'])): ?><img src="assets/images/dokter/<?= $e($dokter['foto']) ?>" class="img-fluid rounded" style="max-height:160px"><?php else: ?><i class="bi bi-person-badge text-secondary" style="font-size:5rem"></i><?php endif; ?>
</div>
<div class="col-md-9">
<table class="table table-borderless">
<tr><th width="120">Nama</th><td class="fw-semibold"><?= $e($dokter['namadokter']??'') ?></td></tr>
<tr><th>Spesialis</th><td><?= $e($dokter['spesialis']??'-') ?></td></tr>
<tr><th>No HP</th><td><?= $e($dokter['nohp']??'-') ?></td></tr>
<tr><th>Alamat</th><td><?= nl2br($e($dokter['alamat']??'-')) ?></td></tr>
</table>
</div>
</div>
</div>
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Jadwal Praktik</h6>
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th></tr></thead>
<tbody>
<?php if (empty($riwayatJadwal)): ?><tr><td colspan="3" class="text-center text-muted">Belum ada jadwal</td></tr>
<?php else: foreach ($riwayatJadwal as $j): ?>
<tr><td><?= $e($j['haripraktik']) ?></td><td><?= $e(substr($j['jam_mulai']??'',0,5)) ?></td><td><?= $e(substr($j['jam_selesai']??'',0,5)) ?></td></tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
