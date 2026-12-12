<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$jadwal = is_array($jadwal ?? null) ? $jadwal : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<h4 class="fw-bold">Detail Jadwal</h4>
<a href="index.php?module=jadwaldokter&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
<div class="detail-card p-4" style="max-width:500px">
<table class="table table-borderless">
<tr><th>Dokter</th><td><?= $e($jadwal['namadokter']??'') ?></td></tr>
<tr><th>Spesialis</th><td><?= $e($jadwal['spesialis']??'-') ?></td></tr>
<tr><th>Hari</th><td><?= $e($jadwal['haripraktik']??'') ?></td></tr>
<tr><th>Jam</th><td><?= $e(substr($jadwal['jam_mulai']??'',0,5)) ?> - <?= $e(substr($jadwal['jam_selesai']??'',0,5)) ?></td></tr>
</table>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
