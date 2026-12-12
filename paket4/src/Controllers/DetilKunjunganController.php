<?php

namespace App\Controllers;

use App\Models\DetilKunjungan;
use App\Models\Kunjungan;
use mysqli;

class DetilKunjunganController
{
    private mysqli $conn;
    private DetilKunjungan $detilModel;
    private Kunjungan $kunjunganModel;

    public function __construct(
        mysqli $conn,
        DetilKunjungan $detilModel,
        Kunjungan $kunjunganModel
    ) {
        $this->conn = $conn;
        $this->detilModel = $detilModel;
        $this->kunjunganModel = $kunjunganModel;
    }

    public function index(): void
    {
        $idkunjungan = (int) ($_GET['idkunjungan'] ?? 0);
        $detil = $this->detilModel->getByKunjungan($idkunjungan);
        $kunjungan = $this->kunjunganModel->getById($idkunjungan);

        $judul = 'Detail Obat Kunjungan';
        $zona = 'user';
        require VIEW_PATH . 'DetilKunjungan/index.php';
    }

    public function create(): void
    {
        // Redirect ke proses kunjungan
        $id = (int) ($_GET['idkunjungan'] ?? 0);
        header('Location: index.php?module=kunjungan&action=proses&id=' . $id);
        exit;
    }

    public function store(): void
    {
        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $detil = $this->detilModel->getById($id);

        if (!$detil) {
            setFlash('danger', 'Detail tidak ditemukan.');
            header('Location: index.php?module=kunjungan&action=index');
            exit;
        }

        $judul = 'Detail Obat';
        $zona = 'user';
        require VIEW_PATH . 'DetilKunjungan/show.php';
    }

    public function edit(): void
    {
        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }

    public function update(): void
    {
        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iddetilkunjungan'] ?? 0);

        if ($this->detilModel->delete($id)) {
            setFlash('success', 'Detail obat berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus detail obat.');
        }

        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }
}
