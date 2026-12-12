<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$kunjungan = is_array($kunjungan ?? null) ? $kunjungan : [];
$obat = is_array($obat ?? null) ? $obat : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<div><h4 class="fw-bold mb-1">Proses Kunjungan (POS)</h4>
<p class="text-muted mb-0">Pasien: <?= $e($kunjungan['namapasien']??'') ?> | Dokter: <?= $e($kunjungan['namadokter']??'') ?></p></div>
<a href="index.php?module=kunjungan&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=kunjungan&action=simpanProses" id="formProses">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idkunjungan" value="<?= (int)($kunjungan['idkunjungan']??0) ?>">
<div class="mb-3"><label class="form-label fw-semibold">Diagnosis <span class="text-danger">*</span></label>
<textarea name="diagnosis" class="form-control" rows="2" required><?= $e($kunjungan['diagnosis']??'') ?></textarea></div>
<h6 class="fw-bold mb-3">Obat yang diberikan</h6>
<div id="obat-rows">
<div class="row g-2 mb-2 obat-row align-items-end">
<div class="col-md-4"><label class="form-label small">Obat</label>
<select name="idobat[]" class="form-select form-select-sm" required>
<option value="">-- Pilih Obat --</option>
<?php foreach ($obat as $o): ?>
<option value="<?= (int)$o['idobat'] ?>" data-harga="<?= (int)$o['harga'] ?>" data-stok="<?= (int)$o['stok'] ?>">
<?= $e($o['namaobat']) ?> (Stok: <?= (int)$o['stok'] ?>, Rp <?= number_format((int)$o['harga'],0,',','.') ?>)
</option>
<?php endforeach; ?>
</select></div>
<div class="col-md-2"><label class="form-label small">Jumlah</label><input type="number" name="jumlah[]" class="form-control form-control-sm" min="1" value="1" required></div>
<div class="col-md-4"><label class="form-label small">Aturan Pakai</label><input type="text" name="aturanpakai[]" class="form-control form-control-sm" placeholder="3x1 sehari" required></div>
<div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.obat-row').remove()">Hapus</button></div>
</div>
</div>
<button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="tambahObat()">+ Tambah Obat</button>
<div class="row g-3 mt-2">
<div class="col-md-4"><label class="form-label fw-semibold">Jumlah Bayar <span class="text-danger">*</span></label>
<input type="number" name="jumlahbayar" class="form-control" min="0" required></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-success"><i class="bi bi-cash-coin me-1"></i>Simpan Transaksi</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<script>
function tambahObat(){
  const row = document.querySelector('.obat-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => { if(i.type!=='hidden') i.value = i.type==='number' ? 1 : ''; });
  row.querySelector('select').selectedIndex = 0;
  document.getElementById('obat-rows').appendChild(row);
}
</script>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
