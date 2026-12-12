<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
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
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Tambah Jadwal Dokter</h4>
<a href="index.php?module=jadwaldokter&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=jadwaldokter&action=store">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<div class="mb-3"><label class="form-label fw-semibold">Dokter <span class="text-danger">*</span></label>
<select name="iddokter" class="form-select" required>
<option value="">-- Pilih Dokter --</option>
<?php foreach ($dokter as $d): ?><option value="<?= (int)$d['iddokter'] ?>"><?= $e($d['namadokter']) ?> (<?= $e($d['spesialis']??'') ?>)</option><?php endforeach; ?>
</select></div>
<div id="jadwal-rows">
<div class="row g-2 mb-2 align-items-end jadwal-row">
<div class="col-md-3"><label class="form-label small">Hari</label>
<select name="hari[]" class="form-select form-select-sm" required>
<?php foreach ($hariList as $h): ?><option value="<?= $h ?>"><?= $h ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-3"><label class="form-label small">Jam Mulai</label><input type="time" name="jam_mulai[]" class="form-control form-control-sm" required></div>
<div class="col-md-3"><label class="form-label small">Jam Selesai</label><input type="time" name="jam_selesai[]" class="form-control form-control-sm" required></div>
</div>
</div>
<button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="tambahBaris()">+ Tambah Baris</button>
<div><button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Jadwal</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<script>
function tambahBaris(){
  const row = document.querySelector('.jadwal-row').cloneNode(true);
  document.getElementById('jadwal-rows').appendChild(row);
}
</script>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
