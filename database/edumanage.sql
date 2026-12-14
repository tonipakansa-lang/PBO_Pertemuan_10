
CREATE DATABASE IF NOT EXISTS edumanage;

USE edumanage;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    nilai INT NOT NULL
);

-- Contoh data awal
INSERT INTO siswa (nis, nama, nilai)
VALUES
('001', 'Andi', 85),
('002', 'Citra', 90),
('003', 'Budi', 88),
('004', 'Toni', 95);
