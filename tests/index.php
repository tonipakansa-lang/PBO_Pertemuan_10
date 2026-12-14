<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Administrator;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Penilaian;

echo "========================================\n";
echo "       SISTEM AKADEMIK EDUMANAGE\n";
echo "========================================\n\n";

// 1. Membuat Administrator
$admin = new Administrator(
    "Toni Pakansa",
    "admin@edumanage.com"
);

echo "=== ADMINISTRATOR ===\n";
echo "Nama  : " . $admin->getNama() . "\n";
echo "Email : " . $admin->getEmail() . "\n";
echo "Peran : " . $admin->getPeran() . "\n";
echo $admin->kelolaData() . "\n\n";

// 2. Membuat Guru
$guru = new Guru(
    "Pak Budi",
    "budi@edumanage.com"
);

echo "=== GURU ===\n";
echo "Nama  : " . $guru->getNama() . "\n";
echo "Peran : " . $guru->getPeran() . "\n";
echo $guru->mengajar() . "\n\n";

// 3. Membuat Siswa
$siswa1 = new Siswa(
    "Andi",
    "andi@email.com"
);

$siswa2 = new Siswa(
    "Citra",
    "citra@email.com"
);

echo "=== DATA SISWA ===\n";
echo "Siswa 1 : " . $siswa1->getNama() . "\n";
echo "Siswa 2 : " . $siswa2->getNama() . "\n\n";

// 4. Membuat Kelas dan menambahkan siswa
$kelas = new Kelas("X Informatika");

$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

echo "=== DATA KELAS ===\n";
echo "Nama Kelas : " . $kelas->getNama() . "\n";
echo "Jumlah Siswa : " . $kelas->jumlahSiswa() . "\n\n";

// 5. Membuat Mata Pelajaran
$mapel = new MataPelajaran(
    "Pemrograman PHP",
    "PHP001",
    $guru
);

echo "=== MATA PELAJARAN ===\n";
echo "Nama Mapel : " . $mapel->getNama() . "\n";
echo "Kode       : " . $mapel->getKode() . "\n";
echo "Guru       : " . $mapel->getGuru()->getNama() . "\n\n";

// 6. Membuat Penilaian
$penilaian = new Penilaian(
    $siswa1,
    $mapel,
    90
);

echo "=== HASIL PENILAIAN ===\n";
echo "Nama Siswa : " . $penilaian->getSiswa()->getNama() . "\n";
echo "Mata Pelajaran : " .
    $penilaian->getMataPelajaran()->getNama() . "\n";
echo "Nilai : " . $penilaian->getNilai() . "\n";

echo "\n========================================\n";
echo "       PROGRAM EDUMANAGE SELESAI\n";
echo "========================================\n";
