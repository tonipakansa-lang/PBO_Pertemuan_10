<?php
namespace App\Models;

class Administrator extends Pengguna
{
    public function getPeran(): string
    {
        return "Administrator";
    }

    public function kelolaData(): string
    {
        return "Administrator mengelola data akademik.";
    }
}
