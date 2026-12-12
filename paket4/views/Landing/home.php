<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Klinik Widya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-hospital me-2"></i>Klinik Widya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navLanding">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php?module=landing&action=home">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=landing&action=daftardokter">Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=landing&action=daftarobat">Obat</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=landing&action=tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=landing&action=kontak">Kontak</a></li>
                <li class="nav-item"><a class="nav-link btn btn-light text-primary ms-2 px-3" href="index.php?module=auth&action=login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold">Selamat Datang di Klinik Widya</h1>
        <p class="lead mb-4">Pelayanan kesehatan terpercaya dengan dokter berpengalaman dan obat berkualitas.</p>
        <a href="index.php?module=landing&action=daftardokter" class="btn btn-light btn-lg me-2">Lihat Dokter</a>
        <a href="index.php?module=auth&action=login" class="btn btn-outline-light btn-lg">Login Admin</a>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h3 class="fw-bold mb-4 text-center">Dokter Kami</h3>
        <div class="row g-4">
            <?php
            $listDokter = is_array($dokter ?? null) ? array_slice($dokter, 0, 4) : [];
            if (empty($listDokter)):
            ?>
            <div class="col-12 text-center text-muted">Belum ada data dokter.</div>
            <?php else:
                foreach ($listDokter as $d):
            ?>
            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-person-circle text-primary" style="font-size:3rem;"></i>
                        <h6 class="fw-bold mt-2 mb-0"><?= $e($d['namadokter']) ?></h6>
                        <small class="text-muted"><?= $e($d['spesialis'] ?? 'Umum') ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="index.php?module=landing&action=daftardokter" class="btn btn-outline-primary">Lihat Semua Dokter</a>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <p class="mb-0 small">&copy; <?= date('Y') ?> Klinik Widya – Ujian Praktik PBO Paket 4</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
