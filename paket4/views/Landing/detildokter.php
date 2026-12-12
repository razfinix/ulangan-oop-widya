<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$dokter = is_array($dokter ?? null) ? $dokter : [];
$jadwal = is_array($jadwal ?? null) ? $jadwal : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Dokter | Klinik Widya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-hospital me-2"></i>Klinik Widya</a>
<a class="nav-link text-white ms-auto" href="index.php?module=landing&action=daftardokter">Kembali</a>
</div>
</nav>
<div class="container py-5">
<div class="row">
<div class="col-md-4 text-center">
<i class="bi bi-person-circle text-primary" style="font-size:6rem"></i>
</div>
<div class="col-md-8">
<h3 class="fw-bold"><?= $e($dokter['namadokter']??'') ?></h3>
<p class="text-muted"><?= $e($dokter['spesialis']??'Umum') ?></p>
<p><i class="bi bi-telephone me-2"></i><?= $e($dokter['nohp']??'-') ?></p>
<p><i class="bi bi-geo-alt me-2"></i><?= $e($dokter['alamat']??'-') ?></p>
<h5 class="mt-4 fw-bold">Jadwal Praktik</h5>
<table class="table table-bordered table-sm">
<thead><tr><th>Hari</th><th>Jam</th></tr></thead>
<tbody>
<?php if (empty($jadwal)): ?><tr><td colspan="2" class="text-muted">Belum ada jadwal</td></tr>
<?php else: foreach ($jadwal as $j): ?>
<tr><td><?= $e($j['haripraktik']) ?></td><td><?= $e(substr($j['jam_mulai']??'',0,5)) ?> - <?= $e(substr($j['jam_selesai']??'',0,5)) ?></td></tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
