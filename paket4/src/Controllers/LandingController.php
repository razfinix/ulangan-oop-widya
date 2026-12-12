<?php

namespace App\Controllers;

use App\Models\Dokter;
use App\Models\Obat;
use App\Models\JadwalDokter;
use mysqli;

class LandingController
{
    private mysqli $conn;
    private Dokter $dokterModel;
    private Obat $obatModel;
    private JadwalDokter $jadwalModel;

    public function __construct(
        mysqli $conn,
        Dokter $dokterModel,
        Obat $obatModel,
        JadwalDokter $jadwalModel
    ) {
        $this->conn = $conn;
        $this->dokterModel = $dokterModel;
        $this->obatModel = $obatModel;
        $this->jadwalModel = $jadwalModel;
    }

    public function home(): void
    {
        $dokter = $this->dokterModel->getAll();
        $obat = $this->obatModel->getAll();
        $judul = 'Beranda';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/home.php';
    }

    public function daftardokter(): void
    {
        $dokter = $this->dokterModel->getAll();
        $judul = 'Daftar Dokter';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/daftardokter.php';
    }

    public function detildokter(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($id);

        if (!$dokter) {
            setFlash('danger', 'Dokter tidak ditemukan.');
            header('Location: index.php?module=landing&action=daftardokter');
            exit;
        }

        $jadwal = $this->dokterModel->getRiwayatJadwal($id);
        $judul = 'Detail Dokter';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/detildokter.php';
    }

    public function daftarobat(): void
    {
        $obat = $this->obatModel->getAll();
        $judul = 'Daftar Obat';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/daftarobat.php';
    }

    public function kontak(): void
    {
        $judul = 'Kontak';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/kontak.php';
    }

    public function tentang(): void
    {
        $judul = 'Tentang Kami';
        $zona = 'landing';
        require VIEW_PATH . 'Landing/tentang.php';
    }
}
