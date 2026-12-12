<?php
$currentModule = $_GET['module'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? 'index';
?>
<aside class="d-none d-lg-block bg-dark text-white" style="width: var(--sidebar-width); min-height: 100vh; position: sticky; top: 0;">
    <div class="p-3 border-bottom border-secondary">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-hospital me-2"></i>KlinikWidya
        </h5>
        <small class="text-secondary">Paket 4 – Admin Panel</small>
    </div>
    <nav class="nav flex-column p-2">
        <a class="nav-link text-white-50 <?= $currentModule === 'dashboard' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=dashboard&action=index">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <div class="text-uppercase text-secondary small px-3 mt-3 mb-1">Master Data</div>
        <a class="nav-link text-white-50 <?= $currentModule === 'user' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=user&action=index">
            <i class="bi bi-people me-2"></i> User
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'pasien' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=pasien&action=index">
            <i class="bi bi-person-vcard me-2"></i> Pasien
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'dokter' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=dokter&action=index">
            <i class="bi bi-person-badge me-2"></i> Dokter
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'jadwaldokter' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=jadwaldokter&action=index">
            <i class="bi bi-calendar-week me-2"></i> Jadwal Dokter
        </a>

        <div class="text-uppercase text-secondary small px-3 mt-3 mb-1">Obat</div>
        <a class="nav-link text-white-50 <?= $currentModule === 'merk' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=merk&action=index">
            <i class="bi bi-tags me-2"></i> Merk
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'kategori' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=kategori&action=index">
            <i class="bi bi-grid me-2"></i> Kategori
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'obat' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=obat&action=index">
            <i class="bi bi-capsule me-2"></i> Obat
        </a>

        <div class="text-uppercase text-secondary small px-3 mt-3 mb-1">Transaksi</div>
        <a class="nav-link text-white-50 <?= $currentModule === 'pendaftarancheckup' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=pendaftarancheckup&action=index">
            <i class="bi bi-clipboard2-pulse me-2"></i> Pendaftaran
        </a>
        <a class="nav-link text-white-50 <?= $currentModule === 'kunjungan' ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=kunjungan&action=index">
            <i class="bi bi-journal-medical me-2"></i> Kunjungan
        </a>

        <div class="text-uppercase text-secondary small px-3 mt-3 mb-1">Laporan</div>
        <a class="nav-link text-white-50 <?= ($currentModule === 'laporan' && $currentAction === 'laporanharian') ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=laporan&action=laporanharian">
            <i class="bi bi-calendar-day me-2"></i> Harian
        </a>
        <a class="nav-link text-white-50 <?= ($currentModule === 'laporan' && $currentAction === 'laporanbulanan') ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=laporan&action=laporanbulanan">
            <i class="bi bi-calendar-month me-2"></i> Bulanan
        </a>
        <a class="nav-link text-white-50 <?= ($currentModule === 'laporan' && $currentAction === 'laporantahunan') ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=laporan&action=laporantahunan">
            <i class="bi bi-calendar3 me-2"></i> Tahunan
        </a>
        <a class="nav-link text-white-50 <?= ($currentModule === 'laporan' && $currentAction === 'laporanobat') ? 'active bg-primary text-white rounded' : '' ?>"
           href="index.php?module=laporan&action=laporanobat">
            <i class="bi bi-capsule-pill me-2"></i> Obat
        </a>
    </nav>
</aside>
