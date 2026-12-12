<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$pendaftaran = is_array($pendaftaran ?? null) ? $pendaftaran : [];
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
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Edit Pendaftaran</h4>
<a href="index.php?module=pendaftarancheckup&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=pendaftarancheckup&action=update">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)($pendaftaran['idpendaftaran']??0) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Pasien</label>
<select name="idpasien" class="form-select" required>
<?php foreach ($pasien as $p): ?><option value="<?= (int)$p['idpasien'] ?>" <?= ((int)($pendaftaran['idpasien']??0)===(int)$p['idpasien'])?'selected':'' ?>><?= $e($p['namapasien']) ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label fw-semibold">Tanggal Periksa</label>
<input type="date" name="tanggalperiksa" class="form-control" value="<?= $e($pendaftaran['tanggalperiksa']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Jadwal Dokter</label>
<select name="idjadwal" class="form-select" required>
<?php foreach ($jadwal as $j): ?><option value="<?= (int)$j['idjadwal'] ?>" <?= ((int)($pendaftaran['idjadwal']??0)===(int)$j['idjadwal'])?'selected':'' ?>><?= $e($j['namadokter']??'') ?> - <?= $e($j['haripraktik']??'') ?></option><?php endforeach; ?>
</select></div>
<div class="col-12"><label class="form-label fw-semibold">Keluhan</label>
<textarea name="keluhan" class="form-control" rows="4" required><?= $e($pendaftaran['keluhan']??'') ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
