<?php
namespace App\Models;

class MataPelajaran
{
    private string $nama;
    private string $kode;
    private Guru $guru;

    public function __construct(
        string $nama,
        string $kode,
        Guru $guru
    ) {
        $this->nama = $nama;
        $this->kode = $kode;
        $this->guru = $guru;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function getGuru(): Guru
    {
        return $this->guru;
    }
}
