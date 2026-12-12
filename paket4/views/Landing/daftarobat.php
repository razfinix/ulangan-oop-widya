<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$obat = is_array($obat ?? null) ? $obat : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Obat | Klinik Widya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-hospital me-2"></i>Klinik Widya</a>
<div class="navbar-nav ms-auto">
<a class="nav-link" href="index.php?module=landing&action=home">Beranda</a>
<a class="nav-link" href="index.php?module=landing&action=daftardokter">Dokter</a>
<a class="nav-link active" href="index.php?module=landing&action=daftarobat">Obat</a>
<a class="nav-link" href="index.php?module=auth&action=login">Login</a>
</div>
</div>
</nav>
<div class="container py-5">
<h3 class="fw-bold mb-4">Daftar Obat</h3>
<div class="row g-4">
<?php if (empty($obat)): ?><div class="col-12 text-center text-muted">Belum ada data obat.</div>
<?php else: foreach ($obat as $o): ?>
<div class="col-md-3">
<div class="card h-100 shadow-sm border-0">
<div class="card-body text-center">
<i class="bi bi-capsule text-success" style="font-size:2.5rem"></i>
<h6 class="fw-bold mt-2"><?= $e($o['namaobat']) ?></h6>
<small class="text-muted"><?= $e($o['namamerk']??'') ?> · <?= $e($o['namakategori']??'') ?></small>
<p class="fw-semibold text-primary mt-2 mb-0">Rp <?= number_format((int)($o['harga']??0),0,',','.') ?></p>
</div>
</div>
</div>
<?php endforeach; endif; ?>
</div>
</div>
<footer class="bg-dark text-white py-3 text-center"><small>&copy; <?= date('Y') ?> Klinik Widya</small></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
