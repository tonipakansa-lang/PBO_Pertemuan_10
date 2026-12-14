
# EDUMANAGE — SISTEM MANAJEMEN AKADEMIK

## PBO Pertemuan 10
**Materi:** UML Class Diagram dan Relasi Antarkelas

## Deskripsi Proyek
EduManage merupakan sistem manajemen akademik berbasis PHP OOP yang dirancang untuk membantu pengelolaan data akademik sekolah dan perguruan tinggi.

## Fitur Sistem
- Pengelolaan data administrator.
- Pengelolaan data guru.
- Pengelolaan data siswa.
- Pengelolaan kelas.
- Pengelolaan mata pelajaran.
- Pengelolaan penilaian siswa.

## Konsep Pemrograman Berorientasi Objek
- Encapsulation
- Inheritance
- Abstract Class
- Interface
- Generalization
- Realization
- Aggregation
- Association
- Multiplicity

## Struktur Proyek
```text
PBO Pertemuan 10/
├── diagram/
│   ├── edumanage_uml.png
│   └── edumanage_uml.drawio
├── src/
│   ├── Interfaces/
│   │   └── DapatDinilai.php
│   └── Models/
│       ├── Pengguna.php
│       ├── Administrator.php
│       ├── Guru.php
│       ├── Siswa.php
│       ├── Kelas.php
│       ├── MataPelajaran.php
│       └── Penilaian.php
├── tests/
├── vendor/
├── composer.json
├── composer.lock
├── index.php
├── .gitignore
└── README.md
```

## Instalasi
Jalankan perintah berikut di terminal:

```bash
composer install
composer dump-autoload
```

## Menjalankan Program
```bash
php index.php
```

## Teknologi yang Digunakan
- PHP 8.2+
- Composer
- Visual Studio Code
- Draw.io
- Object-Oriented Programming (OOP)

## Tujuan Proyek
Menerapkan konsep pemrograman berorientasi objek dan memahami hubungan antarkelas menggunakan UML Class Diagram.

## Kesimpulan
EduManage merupakan contoh penerapan PHP OOP yang menggunakan beberapa class, abstract class, interface, inheritance, aggregation, dan association untuk membangun sistem manajemen akademik sederhana.
