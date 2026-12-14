
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\SiswaRepository;

$pesan = "";
$jenisPesan = "success";
$siswa = [];

try {
    $db = Database::connect();
    $repo = new SiswaRepository($db);

    // PROSES TAMBAH, EDIT, DAN HAPUS
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'tambah') {
            $nis = trim($_POST['nis'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $nilai = filter_var($_POST['nilai'] ?? null, FILTER_VALIDATE_INT);

            if ($nis === '' || $nama === '' || $nilai === false || $nilai === null) {
                $pesan = "Semua kolom wajib diisi dengan benar.";
                $jenisPesan = "error";
            } elseif ($nilai < 0 || $nilai > 100) {
                $pesan = "Nilai harus antara 0 sampai 100.";
                $jenisPesan = "error";
            } else {
                $repo->save($nis, $nama, $nilai);
                $pesan = "Data siswa berhasil ditambahkan!";
            }
        }

        elseif ($aksi === 'edit') {
            $nis = trim($_POST['nis'] ?? '');
            $nilai = filter_var($_POST['nilai'] ?? null, FILTER_VALIDATE_INT);

            if ($nis === '' || $nilai === false || $nilai === null || $nilai < 0 || $nilai > 100) {
                $pesan = "NIS atau nilai tidak valid.";
                $jenisPesan = "error";
            } elseif ($repo->findByNis($nis) === null) {
                $pesan = "Data siswa tidak ditemukan.";
                $jenisPesan = "error";
            } else {
                $repo->updateNilai($nis, $nilai);
                $pesan = "Nilai siswa berhasil diperbarui!";
            }
        }

        elseif ($aksi === 'hapus') {
            $nis = trim($_POST['nis'] ?? '');

            if ($nis === '') {
                $pesan = "NIS tidak valid.";
                $jenisPesan = "error";
            } else {
                $jumlah = $repo->delete($nis);

                if ($jumlah > 0) {
                    $pesan = "Data siswa berhasil dihapus!";
                } else {
                    $pesan = "Data siswa tidak ditemukan.";
                    $jenisPesan = "error";
                }
            }
        }
    }

    // MENAMPILKAN DATA
    $siswa = $repo->findAll();

} catch (\PDOException $e) {
    $pesan = "Terjadi kesalahan database. Periksa NIS atau koneksi database.";
    $jenisPesan = "error";
}

function aman($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduManage - Data Siswa</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #123b70;
            color: white;
            padding: 25px 8%;
        }

        header h1 {
            margin: 0;
        }

        header p {
            margin-bottom: 0;
            color: #dbeafe;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h2 {
            margin-top: 0;
            color: #123b70;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            color: white;
        }

        .btn-tambah {
            margin-top: 18px;
            padding: 12px 22px;
            background: #2563eb;
        }

        .btn-edit {
            background: #d97706;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .pesan {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            background: #dcfce7;
            color: #166534;
        }

        .pesan.error {
            background: #fee2e2;
            color: #991b1b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eaf1fb;
            color: #123b70;
        }

        .aksi {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .aksi input {
            width: 75px;
        }

        .form-hapus {
            display: inline;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 750px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>EduManage</h1>
    <p>Sistem Manajemen Akademik - Data Siswa</p>
</header>

<div class="container">

    <div class="card">
        <h2>Form Tambah Siswa</h2>

        <?php if ($pesan !== ""): ?>
            <div class="pesan <?= $jenisPesan === 'error' ? 'error' : '' ?>">
                <?= aman($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-grid">
                <div>
                    <label>NIS</label>
                    <input type="text" name="nis" maxlength="10" required>
                </div>

                <div>
                    <label>Nama Siswa</label>
                    <input type="text" name="nama" maxlength="100" required>
                </div>

                <div>
                    <label>Nilai</label>
                    <input type="number" name="nilai" min="0" max="100" required>
                </div>
            </div>

            <button type="submit" class="btn-tambah">+ Tambah Siswa</button>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Data Siswa</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($siswa) > 0): ?>
                    <?php foreach ($siswa as $index => $data): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= aman($data['nis']) ?></td>
                            <td><?= aman($data['nama']) ?></td>
                            <td><?= aman($data['nilai']) ?></td>

                            <td>
                                <div class="aksi">

                                    <form method="POST" class="aksi">
                                        <input type="hidden" name="aksi" value="edit">
                                        <input type="hidden" name="nis"
                                               value="<?= aman($data['nis']) ?>">

                                        <input type="number" name="nilai"
                                               min="0" max="100"
                                               value="<?= aman($data['nilai']) ?>"
                                               required>

                                        <button type="submit" class="btn-edit">
                                            Edit
                                        </button>
                                    </form>

                                    <form method="POST" class="form-hapus"
                                          onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">

                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="nis"
                                               value="<?= aman($data['nis']) ?>">

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada data siswa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<footer>
    &copy; 2026 EduManage - PBO Pertemuan 11
</footer>

</body>
</html>
