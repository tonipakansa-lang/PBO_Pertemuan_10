<?php
namespace App\Models;

class Kelas
{
    private string $nama;

    /** @var Siswa[] */
    private array $daftarSiswa = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $siswa): void
    {
        $this->daftarSiswa[] = $siswa;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function getDaftarSiswa(): array
    {
        return $this->daftarSiswa;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
