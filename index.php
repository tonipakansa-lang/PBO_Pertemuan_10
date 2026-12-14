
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

// DATA ADMINISTRATOR
$admin = new Administrator("Toni Pakansa", "admin@edumanage.com");

echo "=== ADMINISTRATOR ===\n";
echo "Nama  : " . $admin->getNama() . "\n";
echo "Email : " . $admin->getEmail() . "\n";
echo "Peran : " . $admin->getPeran() . "\n";
echo $admin->kelolaData() . "\n\n";

// DATA GURU
$guru = new Guru("Pak Budi", "budi@edumanage.com");

echo "=== DATA GURU ===\n";
echo "Nama  : " . $guru->getNama() . "\n";
echo "Peran : " . $guru->getPeran() . "\n";
echo $guru->mengajar() . "\n\n";

// DATA SISWA
$siswa1 = new Siswa("Andi", "andi@email.com");
$siswa2 = new Siswa("Citra", "citra@email.com");

echo "=== DATA SISWA ===\n";
echo "Siswa 1 : " . $siswa1->getNama() . "\n";
echo "Siswa 2 : " . $siswa2->getNama() . "\n\n";

// DATA KELAS
$kelas = new Kelas("X Informatika");
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

echo "=== DATA KELAS ===\n";
echo "Nama Kelas : " . $kelas->getNama() . "\n";
echo "Jumlah Siswa : " . $kelas->jumlahSiswa() . "\n\n";

// DATA MATA PELAJARAN
$mapel = new MataPelajaran("Pemrograman PHP", "PHP001", $guru);

echo "=== MATA PELAJARAN ===\n";
echo "Nama Mapel : " . $mapel->getNama() . "\n";
echo "Kode       : " . $mapel->getKode() . "\n";
echo "Guru       : " . $mapel->getGuru()->getNama() . "\n\n";

// DATA PENILAIAN
$penilaian = new Penilaian($siswa1, $mapel, 90);

echo "=== HASIL PENILAIAN ===\n";
echo "Nama Siswa : " . $penilaian->getSiswa()->getNama() . "\n";
echo "Mata Pelajaran : " . $penilaian->getMataPelajaran()->getNama() . "\n";
echo "Nilai : " . $penilaian->getNilai() . "\n";

echo "\n========================================\n";
echo "       PROGRAM EDUMANAGE SELESAI\n";
echo "========================================\n";
