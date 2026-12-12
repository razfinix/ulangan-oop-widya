<?php

namespace App\Controllers;

use mysqli;

class LaporanController
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function laporanharian(): void
    {
        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE k.tanggalkunjungan = ?
                ORDER BY k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $tanggal);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        $judul = 'Laporan Harian';
        $zona = 'user';
        require VIEW_PATH . 'laporan/laporanharian/index.php';
    }

    public function cetaklaporanharian(): void
    {
        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE k.tanggalkunjungan = ?
                ORDER BY k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $tanggal);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        require VIEW_PATH . 'laporan/cetaklaporanharian/index.php';
    }

    public function laporanbulanan(): void
    {
        $bulan = $_GET['bulan'] ?? date('Y-m');

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE DATE_FORMAT(k.tanggalkunjungan, '%Y-%m') = ?
                ORDER BY k.tanggalkunjungan ASC, k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $bulan);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        $judul = 'Laporan Bulanan';
        $zona = 'user';
        require VIEW_PATH . 'laporan/laporanbulanan/index.php';
    }

    public function cetaklaporanbulanan(): void
    {
        $bulan = $_GET['bulan'] ?? date('Y-m');

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE DATE_FORMAT(k.tanggalkunjungan, '%Y-%m') = ?
                ORDER BY k.tanggalkunjungan ASC, k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $bulan);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        require VIEW_PATH . 'laporan/cetaklaporanbulanan/index.php';
    }

    public function laporantahunan(): void
    {
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE YEAR(k.tanggalkunjungan) = ?
                ORDER BY k.tanggalkunjungan ASC, k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        $rekapBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $rekapBulanan[$i] = ['jumlahkunjungan' => 0, 'totalbiaya' => 0];
        }

        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
            $bln = (int) date('n', strtotime($r['tanggalkunjungan']));
            $rekapBulanan[$bln]['jumlahkunjungan']++;
            $rekapBulanan[$bln]['totalbiaya'] += (int) ($r['totalkunjungan'] ?? 0);
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        $judul = 'Laporan Tahunan';
        $zona = 'user';
        require VIEW_PATH . 'laporan/laporantahunan/index.php';
    }

    public function cetaklaporantahunan(): void
    {
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        $sql = "SELECT
                    k.*,
                    p.namapasien,
                    d.namadokter,
                    u.namauser
                FROM kunjungan k
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN user u ON k.iduser = u.iduser
                WHERE YEAR(k.tanggalkunjungan) = ?
                ORDER BY k.tanggalkunjungan ASC, k.idkunjungan ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalKunjungan = count($rows);
        $totalPendapatan = 0;
        $kunjunganLunas = 0;
        $rekapBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $rekapBulanan[$i] = ['jumlahkunjungan' => 0, 'totalbiaya' => 0];
        }

        foreach ($rows as $r) {
            $totalPendapatan += (int) ($r['totalkunjungan'] ?? 0);
            if (($r['statuspembayaran'] ?? '') === 'Lunas') {
                $kunjunganLunas++;
            }
            $bln = (int) date('n', strtotime($r['tanggalkunjungan']));
            $rekapBulanan[$bln]['jumlahkunjungan']++;
            $rekapBulanan[$bln]['totalbiaya'] += (int) ($r['totalkunjungan'] ?? 0);
        }

        $ringkasan = [
            'total_kunjungan' => $totalKunjungan,
            'total_pendapatan' => $totalPendapatan,
            'kunjungan_lunas' => $kunjunganLunas
        ];

        require VIEW_PATH . 'laporan/cetaklaporantahunan/index.php';
    }

    public function laporanobat(): void
    {
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        $sql = "SELECT
                    o.namaobat,
                    m.namamerk,
                    k.namakategori,
                    SUM(dk.jumlah) AS totaljumlah,
                    COUNT(DISTINCT dk.idkunjungan) AS totaltransaksi,
                    AVG(dk.harga) AS hargarata,
                    SUM(dk.subtotal) AS totalnilai
                FROM detilkunjungan dk
                INNER JOIN obat o ON dk.idobat = o.idobat
                INNER JOIN merk m ON o.idmerk = m.idmerk
                INNER JOIN kategori k ON o.idkategori = k.idkategori
                INNER JOIN kunjungan ku ON dk.idkunjungan = ku.idkunjungan
                WHERE YEAR(ku.tanggalkunjungan) = ?
                GROUP BY o.idobat, o.namaobat, m.namamerk, k.namakategori
                ORDER BY totaljumlah DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalJenis = count($rows);
        $totalPemakaian = 0;
        $totalTransaksi = 0;
        $totalNilai = 0;
        foreach ($rows as $r) {
            $totalPemakaian += (int) ($r['totaljumlah'] ?? 0);
            $totalTransaksi += (int) ($r['totaltransaksi'] ?? 0);
            $totalNilai += (int) ($r['totalnilai'] ?? 0);
        }

        $ringkasanObat = [
            'total_jenis_obat' => $totalJenis,
            'total_pemakaian' => $totalPemakaian,
            'total_transaksi' => $totalTransaksi,
            'total_nilai_obat' => $totalNilai
        ];

        $judul = 'Laporan Pemakaian Obat';
        $zona = 'user';
        require VIEW_PATH . 'laporan/laporanobat/index.php';
    }

    public function cetaklaporanobat(): void
    {
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        $sql = "SELECT
                    o.namaobat,
                    m.namamerk,
                    k.namakategori,
                    SUM(dk.jumlah) AS totaljumlah,
                    COUNT(DISTINCT dk.idkunjungan) AS totaltransaksi,
                    AVG(dk.harga) AS hargarata,
                    SUM(dk.subtotal) AS totalnilai
                FROM detilkunjungan dk
                INNER JOIN obat o ON dk.idobat = o.idobat
                INNER JOIN merk m ON o.idmerk = m.idmerk
                INNER JOIN kategori k ON o.idkategori = k.idkategori
                INNER JOIN kunjungan ku ON dk.idkunjungan = ku.idkunjungan
                WHERE YEAR(ku.tanggalkunjungan) = ?
                GROUP BY o.idobat, o.namaobat, m.namamerk, k.namakategori
                ORDER BY totaljumlah DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $totalJenis = count($rows);
        $totalPemakaian = 0;
        $totalTransaksi = 0;
        $totalNilai = 0;
        foreach ($rows as $r) {
            $totalPemakaian += (int) ($r['totaljumlah'] ?? 0);
            $totalTransaksi += (int) ($r['totaltransaksi'] ?? 0);
            $totalNilai += (int) ($r['totalnilai'] ?? 0);
        }

        $ringkasanObat = [
            'total_jenis_obat' => $totalJenis,
            'total_pemakaian' => $totalPemakaian,
            'total_transaksi' => $totalTransaksi,
            'total_nilai_obat' => $totalNilai
        ];

        require VIEW_PATH . 'laporan/cetaklaporanobat/index.php';
    }
}
