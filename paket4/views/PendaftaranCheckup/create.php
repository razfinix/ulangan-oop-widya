<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$pasien = is_array($pasien ?? null) ? $pasien : [];
$jadwal = is_array($jadwal ?? null) ? $jadwal : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Tambah Pendaftaran Checkup</h4>
<a href="index.php?module=pendaftarancheckup&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=pendaftarancheckup&action=store">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Pasien <span class="text-danger">*</span></label>
<select name="idpasien" class="form-select" required>
<option value="">-- Pilih Pasien --</option>
<?php foreach ($pasien as $p): ?><option value="<?= (int)$p['idpasien'] ?>"><?= $e($p['namapasien']) ?> <?= !empty($p['nohp']) ? '- '.$e($p['nohp']) : '' ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label fw-semibold">Tanggal Periksa <span class="text-danger">*</span></label>
<input type="date" name="tanggalperiksa" class="form-control" min="<?= date('Y-m-d') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Jadwal Dokter <span class="text-danger">*</span></label>
<select name="idjadwal" class="form-select" required>
<option value="">-- Pilih Jadwal --</option>
<?php foreach ($jadwal as $j): ?>
<option value="<?= (int)$j['idjadwal'] ?>">
<?= $e($j['namadokter']??'') ?> - <?= $e($j['haripraktik']??'') ?> (<?= $e(substr($j['jam_mulai']??'',0,5)) ?>-<?= $e(substr($j['jam_selesai']??'',0,5)) ?>)
</option>
<?php endforeach; ?>
</select></div>
<div class="col-12"><label class="form-label fw-semibold">Keluhan <span class="text-danger">*</span></label>
<textarea name="keluhan" class="form-control" rows="4" required></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
