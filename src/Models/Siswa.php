<?php
namespace App\Models;

use App\Interfaces\DapatDinilai;
use InvalidArgumentException;

class Siswa extends Pengguna implements DapatDinilai
{
    private int $nilai = 0;

    public function getPeran(): string
    {
        return "Siswa";
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new InvalidArgumentException(
                "Nilai harus antara 0 sampai 100."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
