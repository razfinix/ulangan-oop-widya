<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Kunjungan;
use App\Models\PendaftaranCheckup;
use mysqli;

class DashboardController
{
    private mysqli $conn;
    private User $userModel;
    private Pasien $pasienModel;
    private Dokter $dokterModel;
    private Obat $obatModel;
    private Kunjungan $kunjunganModel;
    private PendaftaranCheckup $pendaftaranModel;

    public function __construct(
        mysqli $conn,
        User $userModel,
        Pasien $pasienModel,
        Dokter $dokterModel,
        Obat $obatModel,
        Kunjungan $kunjunganModel,
        PendaftaranCheckup $pendaftaranModel
    ) {
        $this->conn = $conn;
        $this->userModel = $userModel;
        $this->pasienModel = $pasienModel;
        $this->dokterModel = $dokterModel;
        $this->obatModel = $obatModel;
        $this->kunjunganModel = $kunjunganModel;
        $this->pendaftaranModel = $pendaftaranModel;
    }

    public function index(): void
    {
        $statUser = $this->userModel->getStatistics();
        $statPasien = $this->pasienModel->getStatistics();
        $statDokter = $this->dokterModel->getStatistics();
        $statObat = $this->obatModel->getStatistics();
        $statPendaftaran = $this->pendaftaranModel->getStatistics();

        $judul = 'Dashboard';
        $zona = 'user';
        require VIEW_PATH . 'Dashboard/index.php';
    }
}
