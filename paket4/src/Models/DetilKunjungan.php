<?php

namespace App\Models;

use mysqli;
use RuntimeException;

class DetilKunjungan
{
    private mysqli $conn;
    private string $table = 'detilkunjungan';

    /**
     * Constructor
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Mengambil seluruh detail obat berdasarkan ID kunjungan.
     *
     * Digunakan pada halaman detail kunjungan untuk menampilkan
     * obat yang diberikan kepada pasien.
     *
     * @return array
     */
    public function getByKunjungan(int $idkunjungan): array
    {
        if ($idkunjungan <= 0) {
            return [];
        }

        $sql = "
            SELECT
                dk.iddetilkunjungan,
                dk.idkunjungan,
                dk.idobat,
                dk.jumlah,
                dk.harga,
                dk.subtotal,
                dk.aturanpakai,
                o.namaobat,
                o.foto,
                o.stok AS stoktersisa
            FROM {$this->table} dk
            INNER JOIN obat o
                ON dk.idobat = o.idobat
            WHERE dk.idkunjungan = ?
            ORDER BY dk.iddetilkunjungan ASC
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query detail kunjungan: ' .
                $this->conn->error
            );
        }

        $stmt->bind_param('i', $idkunjungan);

        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException(
                'Gagal mengambil detail kunjungan: ' . $error
            );
        }

        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $data;
    }

    /**
     * Mengambil satu detail berdasarkan ID.
     */
    public function getById(int $iddetilkunjungan): ?array
    {
        if ($iddetilkunjungan <= 0) {
            return null;
        }

        $sql = "
            SELECT
                dk.iddetilkunjungan,
                dk.idkunjungan,
                dk.idobat,
                dk.jumlah,
                dk.harga,
                dk.subtotal,
                dk.aturanpakai,
                o.namaobat,
                o.foto
            FROM {$this->table} dk
            INNER JOIN obat o
                ON dk.idobat = o.idobat
            WHERE dk.iddetilkunjungan = ?
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $iddetilkunjungan);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Menyimpan detail obat baru.
     * Digunakan di dalam transaksi simpanProses.
     *
     * @return int|false  ID detail yang baru dibuat atau false
     */
    public function create(
        int $idkunjungan,
        int $idobat,
        int $jumlah,
        int $harga,
        int $subtotal,
        string $aturanpakai
    ): int|false {
        if (
            $idkunjungan <= 0 ||
            $idobat <= 0 ||
            $jumlah <= 0 ||
            $harga < 0 ||
            $subtotal < 0
        ) {
            return false;
        }

        $sql = "INSERT INTO {$this->table}
                (
                    idkunjungan,
                    idobat,
                    jumlah,
                    harga,
                    subtotal,
                    aturanpakai
                )
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            'iiiiis',
            $idkunjungan,
            $idobat,
            $jumlah,
            $harga,
            $subtotal,
            $aturanpakai
        );

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $id = (int) $this->conn->insert_id;
        $stmt->close();

        return $id > 0 ? $id : false;
    }

    /**
     * Menghapus detail berdasarkan ID.
     */
    public function delete(int $iddetilkunjungan): bool
    {
        if ($iddetilkunjungan <= 0) {
            return false;
        }

        $sql = "DELETE FROM {$this->table}
                WHERE iddetilkunjungan = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $iddetilkunjungan);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus seluruh detail berdasarkan ID kunjungan.
     */
    public function deleteByKunjungan(int $idkunjungan): bool
    {
        if ($idkunjungan <= 0) {
            return false;
        }

        $sql = "DELETE FROM {$this->table}
                WHERE idkunjungan = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $idkunjungan);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
}
