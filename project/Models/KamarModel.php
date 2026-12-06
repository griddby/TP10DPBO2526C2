<?php
class KamarModel{
    public function __construct(private PDO $db) {}

    // Mengambil semua data kamar
    public function getAllKamar(): array
    {
        $stmt = $this->db->query('SELECT id_kamar, kode_kamar, jenis_hewan, harga_per_hari, status_kamar FROM kamar');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data kamar berdasarkan ID
    public function getByIdKamar(int $id_kamar): ?array
    {
        $stmt = $this->db->prepare('SELECT id_kamar, kode_kamar, jenis_hewan, harga_per_hari, status_kamar FROM kamar WHERE id_kamar = :id_kamar');
        $stmt->execute([':id_kamar' => $id_kamar]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data kamar
    public function createKamar(string $kode_kamar, string $jenis_hewan, float $harga_per_hari, string $status_kamar): bool
    {
        $stmt = $this->db->prepare('INSERT INTO kamar (kode_kamar, jenis_hewan, harga_per_hari, status_kamar) VALUES (:kode_kamar, :jenis_hewan, :harga_per_hari, :status_kamar)');
        return $stmt->execute([
            ':kode_kamar' => $kode_kamar,
            ':jenis_hewan' => $jenis_hewan,
            ':harga_per_hari' => $harga_per_hari,
            ':status_kamar' => $status_kamar
        ]);
    }

    // Mengubah data kamar
    public function updateKamar(int $id_kamar, string $kode_kamar, string $jenis_hewan, float $harga_per_hari, string $status_kamar): bool
    {
        $stmt = $this->db->prepare('UPDATE kamar SET kode_kamar = :kode_kamar, jenis_hewan = :jenis_hewan, harga_per_hari = :harga_per_hari, status_kamar = :status_kamar WHERE id_kamar = :id_kamar');
        return $stmt->execute([
            ':id_kamar' => $id_kamar,
            ':kode_kamar' => $kode_kamar,
            ':jenis_hewan' => $jenis_hewan,
            ':harga_per_hari' => $harga_per_hari,
            ':status_kamar' => $status_kamar
        ]);
    }

    // Menghapus data kamar
    public function deleteKamar(int $id_kamar): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kamar WHERE id_kamar = :id_kamar');
        return $stmt->execute([':id_kamar' => $id_kamar]);
    }
}