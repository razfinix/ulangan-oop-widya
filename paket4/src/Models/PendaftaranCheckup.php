<?php

namespace App\Models;

use mysqli;
use RuntimeException;

class PendaftaranCheckup
{
    private mysqli $conn;
    private string $table = 'pendaftarancheckup';

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Mengambil seluruh data pendaftaran.
     */
    public function getAll(): array
    {
        $sql = "SELECT
                    pc.*,
                    p.namapasien,
                    p.nohp,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                ORDER BY pc.tanggalpengajuan DESC,
                         pc.idpendaftaran DESC";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Statistik untuk dashboard.
     */
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_pendaftaran,
                    SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
                    SUM(CASE WHEN status = 'Disetujui' THEN 1 ELSE 0 END) AS disetujui,
                    SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak
                FROM pendaftarancheckup";

        $result = $this->conn->query($sql);

        return $result->fetch_assoc() ?: [
            'total_pendaftaran' => 0,
            'menunggu' => 0,
            'disetujui' => 0,
            'ditolak' => 0
        ];
    }

    /**
     * Mengambil satu data berdasarkan ID.
     */
    public function getById(int $idpendaftaran): ?array
    {
        if ($idpendaftaran <= 0) {
            return null;
        }

        $sql = "SELECT
                    pc.*,
                    p.namapasien,
                    p.nohp,
                    p.alamat,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.idpendaftaran = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $idpendaftaran);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Membuat pendaftaran baru.
     */
    public function create(
        int $idpasien,
        int $idjadwal,
        string $tanggalperiksa,
        string $keluhan
    ): bool {
        if ($idpasien <= 0 || $idjadwal <= 0) {
            return false;
        }

        $sql = "INSERT INTO {$this->table}
                (
                    idpasien,
                    idjadwal,
                    tanggalperiksa,
                    keluhan,
                    status
                )
                VALUES (?, ?, ?, ?, 'Menunggu')";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            'iiss',
            $idpasien,
            $idjadwal,
            $tanggalperiksa,
            $keluhan
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data pendaftaran.
     */
    public function update(
        int $idpendaftaran,
        int $idpasien,
        int $idjadwal,
        string $tanggalperiksa,
        string $keluhan
    ): bool {
        if ($idpendaftaran <= 0 || $idpasien <= 0 || $idjadwal <= 0) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET idpasien = ?,
                    idjadwal = ?,
                    tanggalperiksa = ?,
                    keluhan = ?
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            'iissi',
            $idpasien,
            $idjadwal,
            $tanggalperiksa,
            $keluhan,
            $idpendaftaran
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menyetujui pendaftaran.
     */
    public function approve(int $idpendaftaran, ?string $catatanadmin = null): bool
    {
        if ($idpendaftaran <= 0) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET status = 'Disetujui',
                    catatanadmin = ?
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            'si',
            $catatanadmin,
            $idpendaftaran
        );

        $success = $stmt->execute() && $stmt->affected_rows === 1;
        $stmt->close();

        return $success;
    }

    /**
     * Menolak pendaftaran.
     */
    public function reject(int $idpendaftaran, ?string $catatanadmin = null): bool
    {
        if ($idpendaftaran <= 0) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET status = 'Ditolak',
                    catatanadmin = ?
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            'si',
            $catatanadmin,
            $idpendaftaran
        );

        $success = $stmt->execute() && $stmt->affected_rows === 1;
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus pendaftaran (hanya jika masih Menunggu).
     */
    public function delete(int $idpendaftaran): bool
    {
        if ($idpendaftaran <= 0) {
            return false;
        }

        $sql = "DELETE FROM {$this->table}
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $idpendaftaran);
        $success = $stmt->execute() && $stmt->affected_rows === 1;
        $stmt->close();

        return $success;
    }
}
