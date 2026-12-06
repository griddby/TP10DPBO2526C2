<?php
class HewanModel{
    public function __construct(private PDO $db) {}

    // Mengambil semua data hewan beserta nama pemilik
    public function getAllHewan(): array
    {
        $stmt = $this->db->query('SELECT hewan.id_hewan, hewan.id_pemilik, pemilik.nama_pemilik, hewan.nama_hewan, hewan.jenis_hewan 
                                    FROM hewan 
                                    INNER JOIN pemilik ON hewan.id_pemilik = pemilik.id_pemilik');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data hewan berdasarkan ID
    public function getByIdHewan(int $id_hewan): ?array
    {
        $stmt = $this->db->prepare('SELECT hewan.id_hewan, hewan.id_pemilik, pemilik.nama_pemilik, hewan.nama_hewan, hewan.jenis_hewan 
                                    FROM hewan 
                                    INNER JOIN pemilik ON hewan.id_pemilik = pemilik.id_pemilik 
                                    WHERE hewan.id_hewan = :id_hewan');
        $stmt->execute([':id_hewan' => $id_hewan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data hewan
    public function createHewan(int $id_pemilik, string $nama_hewan, string $jenis_hewan): bool
    {
        $stmt = $this->db->prepare('INSERT INTO hewan (id_pemilik, nama_hewan, jenis_hewan) VALUES (:id_pemilik, :nama_hewan, :jenis_hewan)');
        return $stmt->execute([
            ':id_pemilik' => $id_pemilik,
            ':nama_hewan' => $nama_hewan,
            ':jenis_hewan' => $jenis_hewan,
        ]);
    }

    // Mengubah data hewan
    public function updateHewan(int $id_hewan, int $id_pemilik, string $nama_hewan, string $jenis_hewan): bool
    {
        $stmt = $this->db->prepare('UPDATE hewan SET id_pemilik = :id_pemilik, nama_hewan = :nama_hewan, jenis_hewan = :jenis_hewan WHERE id_hewan = :id_hewan');
        return $stmt->execute([
            ':id_hewan' => $id_hewan,
            ':id_pemilik' => $id_pemilik,
            ':nama_hewan' => $nama_hewan,
            ':jenis_hewan' => $jenis_hewan
        ]);
    }

    // Menghapus data hewan
    public function deleteHewan(int $id_hewan): bool
    {
        $stmt = $this->db->prepare('DELETE FROM hewan WHERE id_hewan = :id_hewan');
        return $stmt->execute([':id_hewan' => $id_hewan]);
    }
}