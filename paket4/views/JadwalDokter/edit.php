<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$jadwal = is_array($jadwal ?? null) ? $jadwal : [];
$dokter = is_array($dokter ?? null) ? $dokter : [];
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Edit Jadwal</h4>
<a href="index.php?module=jadwaldokter&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4" style="max-width:600px">
<form method="POST" action="index.php?module=jadwaldokter&action=update">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idjadwal" value="<?= (int)($jadwal['idjadwal'] ?? 0) ?>">
<div class="mb-3"><label class="form-label fw-semibold">Dokter</label>
<select name="iddokter" class="form-select" required>
<?php foreach ($dokter as $d): ?><option value="<?= (int)$d['iddokter'] ?>" <?= ((int)($jadwal['iddokter']??0)===(int)$d['iddokter'])?'selected':'' ?>><?= $e($d['namadokter']) ?></option><?php endforeach; ?>
</select></div>
<div class="mb-3"><label class="form-label fw-semibold">Hari</label>
<select name="haripraktik" class="form-select" required>
<?php foreach ($hariList as $h): ?><option value="<?= $h ?>" <?= ($jadwal['haripraktik']??'')===$h?'selected':'' ?>><?= $h ?></option><?php endforeach; ?>
</select></div>
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" value="<?= $e(substr($jadwal['jam_mulai']??'',0,5)) ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" value="<?= $e(substr($jadwal['jam_selesai']??'',0,5)) ?>" required></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
