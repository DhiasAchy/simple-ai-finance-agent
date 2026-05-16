CREATE DATABASE ai_finance;

USE ai_finance;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    kategori VARCHAR(100),
    subkategori VARCHAR(100),
    merek VARCHAR(100),
    nominal INT,
    catatan TEXT
);

CREATE TABLE ai_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_input TEXT,
    ai_response LONGTEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);