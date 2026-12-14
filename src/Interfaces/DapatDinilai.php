<?php

namespace App\Interfaces;

interface DapatDinilai
{
    public function setNilai(int $nilai): void;

    public function getNilai(): int;
}