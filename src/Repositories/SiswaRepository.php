<?php
namespace App\Repositories;

class SiswaRepository
{
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM siswa ORDER BY nama ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findByNis(string $nis): ?array
    {
        $sql = "SELECT * FROM siswa WHERE nis = :nis";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nis' => $nis]);
        return $stmt->fetch() ?: null;
    }

    public function save(string $nis, string $nama, int $nilai): bool
    {
        $sql = "INSERT INTO siswa (nis, nama, nilai)
                VALUES (:nis, :nama, :nilai)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nis' => $nis,
            'nama' => $nama,
            'nilai' => $nilai
        ]);
    }

    public function updateNilai(string $nis, int $nilai): bool
    {
        $sql = "UPDATE siswa SET nilai = :nilai WHERE nis = :nis";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nilai' => $nilai,
            'nis' => $nis
        ]);
    }

    public function delete(string $nis): int
    {
        $sql = "DELETE FROM siswa WHERE nis = :nis";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nis' => $nis]);

        return $stmt->rowCount();
    }
}