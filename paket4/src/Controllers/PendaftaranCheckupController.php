<?php

namespace App\Controllers;

use App\Models\PendaftaranCheckup;
use App\Models\Pasien;
use App\Models\JadwalDokter;
use mysqli;

class PendaftaranCheckupController
{
    private mysqli $conn;
    private PendaftaranCheckup $pendaftaranModel;
    private Pasien $pasienModel;
    private JadwalDokter $jadwalModel;

    public function __construct(
        mysqli $conn,
        PendaftaranCheckup $pendaftaranModel,
        Pasien $pasienModel,
        JadwalDokter $jadwalModel
    ) {
        $this->conn = $conn;
        $this->pendaftaranModel = $pendaftaranModel;
        $this->pasienModel = $pasienModel;
        $this->jadwalModel = $jadwalModel;
    }

    public function index(): void
    {
        $pendaftaran = $this->pendaftaranModel->getAll();
        $statistik = $this->pendaftaranModel->getStatistics();
        $judul = 'Pendaftaran Checkup';
        $zona = 'user';
        require VIEW_PATH . 'PendaftaranCheckup/index.php';
    }

    public function create(): void
    {
        $pasien = $this->pasienModel->getAll();
        $jadwal = $this->jadwalModel->getAll();
        $judul = 'Tambah Pendaftaran Checkup';
        $zona = 'user';
        require VIEW_PATH . 'PendaftaranCheckup/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        $tanggalperiksa = $_POST['tanggalperiksa'] ?? '';
        $keluhan = trim($_POST['keluhan'] ?? '');

        if ($idpasien <= 0 || $idjadwal <= 0 || $tanggalperiksa === '' || $keluhan === '') {
            setFlash('danger', 'Semua field wajib diisi.');
            header('Location: index.php?module=pendaftarancheckup&action=create');
            exit;
        }

        if ($this->pendaftaranModel->create($idpasien, $idjadwal, $tanggalperiksa, $keluhan)) {
            setFlash('success', 'Pendaftaran checkup berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan pendaftaran.');
        }

        header('Location: index.php?module=pendaftarancheckup&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pendaftaran = $this->pendaftaranModel->getById($id);

        if (!$pendaftaran) {
            setFlash('danger', 'Pendaftaran tidak ditemukan.');
            header('Location: index.php?module=pendaftarancheckup&action=index');
            exit;
        }

        $judul = 'Detail Pendaftaran Checkup';
        $zona = 'user';
        require VIEW_PATH . 'PendaftaranCheckup/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pendaftaran = $this->pendaftaranModel->getById($id);

        if (!$pendaftaran || $pendaftaran['status'] !== 'Menunggu') {
            setFlash('danger', 'Pendaftaran tidak dapat diedit.');
            header('Location: index.php?module=pendaftarancheckup&action=index');
            exit;
        }

        $pasien = $this->pasienModel->getAll();
        $jadwal = $this->jadwalModel->getAll();
        $judul = 'Edit Pendaftaran Checkup';
        $zona = 'user';
        require VIEW_PATH . 'PendaftaranCheckup/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpendaftaran'] ?? 0);
        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        $tanggalperiksa = $_POST['tanggalperiksa'] ?? '';
        $keluhan = trim($_POST['keluhan'] ?? '');

        if ($this->pendaftaranModel->update($id, $idpasien, $idjadwal, $tanggalperiksa, $keluhan)) {
            setFlash('success', 'Pendaftaran berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui pendaftaran.');
        }

        header('Location: index.php?module=pendaftarancheckup&action=index');
        exit;
    }

    public function approve(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpendaftaran'] ?? 0);
        $catatan = trim($_POST['catatanadmin'] ?? '') ?: null;

        if ($this->pendaftaranModel->approve($id, $catatan)) {
            setFlash('success', 'Pendaftaran berhasil disetujui.');
        } else {
            setFlash('danger', 'Gagal menyetujui pendaftaran.');
        }

        header('Location: index.php?module=pendaftarancheckup&action=index');
        exit;
    }

    public function reject(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpendaftaran'] ?? 0);
        $catatan = trim($_POST['catatanadmin'] ?? '') ?: null;

        if ($this->pendaftaranModel->reject($id, $catatan)) {
            setFlash('success', 'Pendaftaran berhasil ditolak.');
        } else {
            setFlash('danger', 'Gagal menolak pendaftaran.');
        }

        header('Location: index.php?module=pendaftarancheckup&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpendaftaran'] ?? 0);

        if ($this->pendaftaranModel->delete($id)) {
            setFlash('success', 'Pendaftaran berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus pendaftaran. Hanya status Menunggu yang dapat dihapus.');
        }

        header('Location: index.php?module=pendaftarancheckup&action=index');
        exit;
    }
}
