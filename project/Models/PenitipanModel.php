
<?php
class PenitipanModel{
    public function __construct(private PDO $db) {}

    // Mengambil semua data penitipan
    public function getAllPenitipan(): array
    {
        $stmt = $this->db->query('SELECT penitipan.id_penitipan, penitipan.id_hewan, penitipan.id_kamar, pemilik.nama_pemilik, hewan.nama_hewan, kamar.kode_kamar, penitipan.tanggal_masuk, penitipan.tanggal_keluar, penitipan.status_penitipan
                                    FROM penitipan
                                    INNER JOIN hewan ON hewan.id_hewan = penitipan.id_hewan
                                    INNER JOIN kamar ON kamar.id_kamar = penitipan.id_kamar
                                    INNER JOIN pemilik ON hewan.id_pemilik = pemilik.id_pemilik');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data penitipan berdasarkan ID
    public function getByIdPenitipan(int $id_penitipan): ?array
    {
        $stmt = $this->db->prepare('SELECT penitipan.id_penitipan, penitipan.id_hewan, penitipan.id_kamar, pemilik.nama_pemilik, hewan.nama_hewan, kamar.kode_kamar, penitipan.tanggal_masuk, penitipan.tanggal_keluar, penitipan.status_penitipan
                                    FROM penitipan
                                    INNER JOIN hewan ON hewan.id_hewan = penitipan.id_hewan
                                    INNER JOIN kamar ON kamar.id_kamar = penitipan.id_kamar
                                    INNER JOIN pemilik ON hewan.id_pemilik = pemilik.id_pemilik
                                    WHERE penitipan.id_penitipan = :id_penitipan');
        $stmt->execute([':id_penitipan' => $id_penitipan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data penitipan
    public function createPenitipan(int $id_hewan, int $id_kamar, string $tanggal_masuk, string $tanggal_keluar, string $status_penitipan): bool
    {
        $stmt = $this->db->prepare('INSERT INTO penitipan (id_hewan, id_kamar, tanggal_masuk, tanggal_keluar, status_penitipan) VALUES (:id_hewan, :id_kamar, :tanggal_masuk, :tanggal_keluar, :status_penitipan)');
        return $stmt->execute([
            ':id_hewan' => $id_hewan,
            ':id_kamar' => $id_kamar,
            ':tanggal_masuk' => $tanggal_masuk,
            ':tanggal_keluar' => $tanggal_keluar,
            ':status_penitipan' => $status_penitipan
        ]);
    }

    // Mengubah data penitipan
    public function updatePenitipan(int $id_penitipan, int $id_hewan, int $id_kamar, string $tanggal_masuk, string $tanggal_keluar, string $status_penitipan): bool
    {
        $stmt = $this->db->prepare('UPDATE penitipan SET id_hewan = :id_hewan, id_kamar = :id_kamar, tanggal_masuk = :tanggal_masuk, tanggal_keluar = :tanggal_keluar, status_penitipan = :status_penitipan WHERE id_penitipan = :id_penitipan');
        return $stmt->execute([
            ':id_penitipan' => $id_penitipan,
            ':id_hewan' => $id_hewan,
            ':id_kamar' => $id_kamar,
            ':tanggal_masuk' => $tanggal_masuk,
            ':tanggal_keluar' => $tanggal_keluar,
            ':status_penitipan' => $status_penitipan
        ]);
    }

    // Menghapus data penitipan
    public function deletePenitipan(int $id_penitipan): bool
    {
        $stmt = $this->db->prepare('DELETE FROM penitipan WHERE id_penitipan = :id_penitipan');
        return $stmt->execute([':id_penitipan' => $id_penitipan]);
    }
}
