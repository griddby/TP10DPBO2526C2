<?php
class PemilikModel{
    public function __construct(private PDO $db) {}

    // Mengambil semua data pemilik
    public function getAllPemilik(): array
    {
        $stmt = $this->db->query('SELECT id_pemilik, nama_pemilik, no_hp FROM pemilik');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data pemilik berdasarkan ID
    public function getByIdPemilik(int $id_pemilik): ?array
    {
        $stmt = $this->db->prepare('SELECT id_pemilik, nama_pemilik, no_hp FROM pemilik WHERE id_pemilik = :id_pemilik');
        $stmt->execute([':id_pemilik' => $id_pemilik]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data pemilik
    public function createPemilik(string $nama_pemilik, string $no_hp): bool
    {
        $stmt = $this->db->prepare('INSERT INTO pemilik (nama_pemilik, no_hp) VALUES (:nama_pemilik, :no_hp)');
        return $stmt->execute([
            ':nama_pemilik' => $nama_pemilik,
            ':no_hp' => $no_hp,
        ]);
    }

    // Mengubah data pemilik
    public function updatePemilik(int $id_pemilik, string $nama_pemilik, string $no_hp): bool
    {
        $stmt = $this->db->prepare('UPDATE pemilik SET nama_pemilik = :nama_pemilik, no_hp = :no_hp WHERE id_pemilik = :id_pemilik');
        return $stmt->execute([
            ':id_pemilik' => $id_pemilik,
            ':nama_pemilik' => $nama_pemilik,
            ':no_hp' => $no_hp,
        ]);
    }

    // Menghapus data pemilik
    public function deletePemilik(int $id_pemilik): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pemilik WHERE id_pemilik = :id_pemilik');
        return $stmt->execute([':id_pemilik' => $id_pemilik]);
    }
}