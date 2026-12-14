<?php
namespace App\Models;

class Guru extends Pengguna
{
    public function getPeran(): string
    {
        return "Guru";
    }

    public function inputNilai(): string
    {
        return "Guru memasukkan nilai siswa.";
    }

    public function mengajar(): string
    {
        return "Guru melaksanakan kegiatan pembelajaran.";
    }
}
