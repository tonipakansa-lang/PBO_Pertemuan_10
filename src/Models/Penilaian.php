<?php
namespace App\Models;

class Penilaian
{
    private Siswa $siswa;
    private MataPelajaran $mataPelajaran;
    private int $nilai;

    public function __construct(
        Siswa $siswa,
        MataPelajaran $mataPelajaran,
        int $nilai
    ) {
        $this->siswa = $siswa;
        $this->mataPelajaran = $mataPelajaran;
        $this->setNilai($nilai);
    }

    public function setNilai(int $nilai): void
    {
        $this->siswa->setNilai($nilai);
        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function getSiswa(): Siswa
    {
        return $this->siswa;
    }

    public function getMataPelajaran(): MataPelajaran
    {
        return $this->mataPelajaran;
    }
}
