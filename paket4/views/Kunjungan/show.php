<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$kunjungan = is_array($kunjungan ?? null) ? $kunjungan : [];
$detil = is_array($detil ?? null) ? $detil : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<h4 class="fw-bold">Detail Kunjungan #<?= (int)($kunjungan['idkunjungan']??0) ?></h4>
<a href="index.php?module=kunjungan&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
<div class="row g-3">
<div class="col-md-6">
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Informasi Kunjungan</h6>
<table class="table table-sm table-borderless">
<tr><th width="130">Tanggal</th><td><?= $e(date('d-m-Y', strtotime($kunjungan['tanggalkunjungan']??''))) ?></td></tr>
<tr><th>Pasien</th><td><?= $e($kunjungan['namapasien']??'') ?></td></tr>
<tr><th>Dokter</th><td><?= $e($kunjungan['namadokter']??'') ?></td></tr>
<tr><th>Petugas</th><td><?= $e($kunjungan['namauser']??'') ?></td></tr>
<tr><th>Keluhan</th><td><?= nl2br($e($kunjungan['keluhan']??'-')) ?></td></tr>
<tr><th>Diagnosis</th><td><?= nl2br($e($kunjungan['diagnosis']??'-')) ?></td></tr>
<tr><th>Status</th><td><span class="badge bg-<?= ($kunjungan['statuskunjungan']??'')==='Selesai'?'success':'warning' ?>"><?= $e($kunjungan['statuskunjungan']??'') ?></span></td></tr>
</table>
</div>
</div>
<div class="col-md-6">
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Pembayaran</h6>
<table class="table table-sm table-borderless">
<tr><th width="130">Total</th><td class="fw-bold">Rp <?= number_format((int)($kunjungan['totalkunjungan']??0),0,',','.') ?></td></tr>
<tr><th>Dibayar</th><td>Rp <?= number_format((int)($kunjungan['jumlahbayar']??0),0,',','.') ?></td></tr>
<tr><th>Kembalian</th><td>Rp <?= number_format((int)($kunjungan['kembalian']??0),0,',','.') ?></td></tr>
<tr><th>Status Bayar</th><td><span class="badge bg-<?= ($kunjungan['statuspembayaran']??'')==='Lunas'?'success':'danger' ?>"><?= $e($kunjungan['statuspembayaran']??'') ?></span></td></tr>
</table>
</div>
</div>
</div>
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Detail Obat</h6>
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>Obat</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th><th>Aturan Pakai</th></tr></thead>
<tbody>
<?php if (empty($detil)): ?><tr><td colspan="5" class="text-center text-muted">Belum ada obat</td></tr>
<?php else: foreach ($detil as $d): ?>
<tr>
<td><?= $e($d['namaobat']??'') ?></td>
<td><?= (int)($d['jumlah']??0) ?></td>
<td>Rp <?= number_format((int)($d['harga']??0),0,',','.') ?></td>
<td>Rp <?= number_format((int)($d['subtotal']??0),0,',','.') ?></td>
<td><?= $e($d['aturanpakai']??'') ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
