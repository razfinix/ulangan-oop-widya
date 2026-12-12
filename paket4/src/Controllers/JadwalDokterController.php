<?php

namespace App\Controllers;

use App\Models\JadwalDokter;
use App\Models\Dokter;
use mysqli;

class JadwalDokterController
{
    private mysqli $conn;
    private JadwalDokter $jadwalModel;
    private Dokter $dokterModel;

    public function __construct(mysqli $conn, JadwalDokter $jadwalModel, Dokter $dokterModel)
    {
        $this->conn = $conn;
        $this->jadwalModel = $jadwalModel;
        $this->dokterModel = $dokterModel;
    }

    public function index(): void
    {
        $jadwal = $this->jadwalModel->getAll();
        $statistik = $this->jadwalModel->getStatistics();
        $judul = 'Jadwal Dokter';
        $zona = 'user';
        require VIEW_PATH . 'JadwalDokter/index.php';
    }

    public function create(): void
    {
        $dokter = $this->dokterModel->getAll();
        $judul = 'Tambah Jadwal Dokter';
        $zona = 'user';
        require VIEW_PATH . 'JadwalDokter/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $hari = $_POST['hari'] ?? [];
        $mulai = $_POST['jam_mulai'] ?? [];
        $selesai = $_POST['jam_selesai'] ?? [];

        $daftarJadwal = [];
        foreach ($hari as $i => $h) {
            if (!empty($h) && !empty($mulai[$i]) && !empty($selesai[$i])) {
                $daftarJadwal[] = [
                    'hari' => $h,
                    'mulai' => $mulai[$i],
                    'selesai' => $selesai[$i]
                ];
            }
        }

        try {
            if ($this->jadwalModel->createMany($iddokter, $daftarJadwal)) {
                setFlash('success', 'Jadwal dokter berhasil ditambahkan.');
            } else {
                setFlash('danger', 'Gagal menambahkan jadwal.');
            }
        } catch (\Throwable $e) {
            setFlash('danger', $e->getMessage());
        }

        header('Location: index.php?module=jadwaldokter&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $jadwal = $this->jadwalModel->getById($id);

        if (!$jadwal) {
            setFlash('danger', 'Jadwal tidak ditemukan.');
            header('Location: index.php?module=jadwaldokter&action=index');
            exit;
        }

        $judul = 'Detail Jadwal';
        $zona = 'user';
        require VIEW_PATH . 'JadwalDokter/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $jadwal = $this->jadwalModel->getById($id);
        $dokter = $this->dokterModel->getAll();

        if (!$jadwal) {
            setFlash('danger', 'Jadwal tidak ditemukan.');
            header('Location: index.php?module=jadwaldokter&action=index');
            exit;
        }

        $judul = 'Edit Jadwal';
        $zona = 'user';
        require VIEW_PATH . 'JadwalDokter/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idjadwal'] ?? 0);
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $haripraktik = $_POST['haripraktik'] ?? '';
        $jam_mulai = $_POST['jam_mulai'] ?? '';
        $jam_selesai = $_POST['jam_selesai'] ?? '';

        try {
            if ($this->jadwalModel->update($id, $iddokter, $haripraktik, $jam_mulai, $jam_selesai)) {
                setFlash('success', 'Jadwal berhasil diperbarui.');
            } else {
                setFlash('danger', 'Gagal memperbarui jadwal.');
            }
        } catch (\Throwable $e) {
            setFlash('danger', $e->getMessage());
        }

        header('Location: index.php?module=jadwaldokter&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idjadwal'] ?? 0);

        if ($this->jadwalModel->delete($id)) {
            setFlash('success', 'Jadwal berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus jadwal. Mungkin masih digunakan di kunjungan.');
        }

        header('Location: index.php?module=jadwaldokter&action=index');
        exit;
    }
}
