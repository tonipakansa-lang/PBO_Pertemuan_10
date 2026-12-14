
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

try {
    $pdo = Database::connect();

    $input = "' OR '1'='1";

    echo "<h2>Pengujian SQL Injection EduManage</h2>";

    echo "<h3>1. Query Rentan</h3>";

    $sqlRentan = "SELECT * FROM siswa WHERE nis = '$input'";
    $hasilRentan = $pdo->query($sqlRentan)->fetchAll();

    echo "<p>Jumlah data ditemukan: " . count($hasilRentan) . "</p>";

    echo "<h3>2. Query Aman dengan PDO</h3>";

    $stmt = $pdo->prepare(
        "SELECT * FROM siswa WHERE nis = :nis"
    );

    $stmt->execute(['nis' => $input]);
    $hasilAman = $stmt->fetchAll();

    echo "<p>Jumlah data ditemukan: " . count($hasilAman) . "</p>";

    echo "<hr>";
    echo "<p>Prepared Statement memperlakukan input sebagai data biasa.</p>";

} catch (\PDOException $e) {
    echo "Kesalahan database: " . htmlspecialchars($e->getMessage());
}
