<?php

namespace App\Controllers;

use App\Models\Kunjungan;
use App\Models\DetilKunjungan;
use App\Models\Obat;
use mysqli;

class KunjunganController
{
    private mysqli $conn;
    private Kunjungan $kunjunganModel;
    private DetilKunjungan $detilModel;
    private Obat $obatModel;

    public function __construct(
        mysqli $conn,
        Kunjungan $kunjunganModel,
        DetilKunjungan $detilModel,
        Obat $obatModel
    ) {
        $this->conn = $conn;
        $this->kunjunganModel = $kunjunganModel;
        $this->detilModel = $detilModel;
        $this->obatModel = $obatModel;
    }

    public function index(): void
    {
        $kunjungan = $this->kunjunganModel->getAll();
        $judul = 'Data Kunjungan';
        $zona = 'user';
        require VIEW_PATH . 'Kunjungan/index.php';
    }

    public function create(): void
    {
        $pendaftaran = $this->kunjunganModel->getApprovedRegistrations();
        $judul = 'Buat Kunjungan dari Pendaftaran';
        $zona = 'user';
        require VIEW_PATH . 'Kunjungan/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $idpendaftaran = (int) ($_POST['idpendaftaran'] ?? 0);
        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $diagnosis = trim($_POST['diagnosis'] ?? '');

        $idkunjungan = $this->kunjunganModel->createFromRegistration($idpendaftaran, $iduser, $diagnosis);

        if ($idkunjungan) {
            setFlash('success', 'Kunjungan berhasil dibuat dari pendaftaran.');
            header('Location: index.php?module=kunjungan&action=proses&id=' . $idkunjungan);
        } else {
            setFlash('danger', 'Gagal membuat kunjungan dari pendaftaran.');
            header('Location: index.php?module=kunjungan&action=create');
        }
        exit;
    }

    public function proses(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $kunjungan = $this->kunjunganModel->getById($id);

        if (!$kunjungan) {
            setFlash('danger', 'Kunjungan tidak ditemukan.');
            header('Location: index.php?module=kunjungan&action=index');
            exit;
        }

        if ($kunjungan['statuskunjungan'] !== 'Proses' || $kunjungan['statuspembayaran'] !== 'Belum Bayar') {
            setFlash('danger', 'Kunjungan ini sudah diproses.');
            header('Location: index.php?module=kunjungan&action=show&id=' . $id);
            exit;
        }

        $obat = $this->obatModel->getAll();
        $judul = 'Proses Kunjungan (POS)';
        $zona = 'user';
        require VIEW_PATH . 'Kunjungan/proses.php';
    }

    public function simpanProses(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $idkunjungan = (int) ($_POST['idkunjungan'] ?? 0);
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $idobat = $_POST['idobat'] ?? [];
        $jumlah = $_POST['jumlah'] ?? [];
        $aturanpakai = $_POST['aturanpakai'] ?? [];
        $jumlahbayar = (int) ($_POST['jumlahbayar'] ?? 0);

        if ($this->kunjunganModel->simpanProses($idkunjungan, $diagnosis, $idobat, $jumlah, $aturanpakai, $jumlahbayar)) {
            setFlash('success', 'Transaksi kunjungan berhasil disimpan.');
            header('Location: index.php?module=kunjungan&action=show&id=' . $idkunjungan);
        } else {
            setFlash('danger', 'Gagal memproses transaksi. Periksa stok obat dan data input.');
            header('Location: index.php?module=kunjungan&action=proses&id=' . $idkunjungan);
        }
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $kunjungan = $this->kunjunganModel->getById($id);

        if (!$kunjungan) {
            setFlash('danger', 'Kunjungan tidak ditemukan.');
            header('Location: index.php?module=kunjungan&action=index');
            exit;
        }

        $detil = $this->detilModel->getByKunjungan($id);
        $judul = 'Detail Kunjungan';
        $zona = 'user';
        require VIEW_PATH . 'Kunjungan/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $kunjungan = $this->kunjunganModel->getById($id);

        if (!$kunjungan) {
            setFlash('danger', 'Kunjungan tidak ditemukan.');
            header('Location: index.php?module=kunjungan&action=index');
            exit;
        }

        $judul = 'Edit Kunjungan';
        $zona = 'user';
        require VIEW_PATH . 'Kunjungan/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idkunjungan'] ?? 0);
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $statuskunjungan = $_POST['statuskunjungan'] ?? 'Proses';

        if ($this->kunjunganModel->update($id, $diagnosis, $statuskunjungan)) {
            setFlash('success', 'Kunjungan berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui kunjungan.');
        }

        header('Location: index.php?module=kunjungan&action=show&id=' . $id);
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idkunjungan'] ?? 0);

        if ($this->kunjunganModel->delete($id)) {
            setFlash('success', 'Kunjungan berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus kunjungan. Pastikan belum memiliki detail obat.');
        }

        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }
}
