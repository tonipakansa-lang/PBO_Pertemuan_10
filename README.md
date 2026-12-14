\# EduManage — Sistem Akademik



\## Deskripsi

EduManage merupakan aplikasi manajemen data akademik berbasis web menggunakan PHP, MySQL, PDO, dan Composer.



\## Fitur

\- Menampilkan data siswa.

\- Menambahkan data siswa.

\- Mengubah nilai siswa.

\- Menghapus data siswa.

\- Koneksi database menggunakan PDO.

\- CRUD menggunakan Repository Pattern.

\- Pengujian SQL Injection.

\- Perlindungan query menggunakan PDO Prepared Statement.



\## Teknologi

\- PHP 8.3

\- MySQL

\- PDO

\- Composer

\- HTML dan CSS



\## Struktur Folder

```text

PBO pertemuan 10/

├── database/

│   └── edumanage.sql

├── public/

│   ├── index.php

│   └── uji\_sql\_injection.php

├── src/

│   ├── Core/

│   │   └── Database.php

│   └── Repositories/

│       └── SiswaRepository.php

├── vendor/

├── composer.json

└── README.md

```



\## Instalasi

1\. Pastikan PHP, Composer, dan MySQL sudah terpasang.

2\. Buat database `edumanage` melalui phpMyAdmin.

3\. Impor file `database/edumanage.sql`.

4\. Jalankan Composer install.

5\. Jalankan server PHP:



```bash

php -S localhost:8000 -t public

```



6\. Buka `http://localhost:8000`.



\## Pengujian SQL Injection

Hasil pengujian menggunakan input `' OR '1'='1`:



\- Query rentan: 4 data ditemukan.

\- PDO Prepared Statement: 0 data ditemukan.



Kesimpulan: Prepared Statement memperlakukan input sebagai data biasa sehingga membantu mencegah SQL Injection.



\## Tujuan

Proyek ini dibuat untuk memenuhi tugas praktikum Pemrograman Berorientasi Objek (PBO) Pertemuan 11.

