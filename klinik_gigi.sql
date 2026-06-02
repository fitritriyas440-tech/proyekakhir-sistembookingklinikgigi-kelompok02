CREATE DATABASE klinik_gigi;
USE klinik_gigi;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    PASSWORD VARCHAR(255),
    foto VARCHAR(255),
    ROLE ENUM('admin','pasien') DEFAULT 'pasien',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter VARCHAR(100),
    spesialis VARCHAR(100),
    pengalaman VARCHAR(100),
    foto VARCHAR(255),
    jadwal VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    dokter_id INT,
    tanggal DATE,
    jam TIME,
    keluhan TEXT,
    pembayaran VARCHAR(255),
    STATUS ENUM('pending','selesai','ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (dokter_id) REFERENCES dokter(id)
);
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    metode_pembayaran ENUM(
        'Transfer Bank',
        'E-Wallet',
        'Cash',
        'QRIS'
    ),

    total_bayar INT,

    bukti_pembayaran VARCHAR(255),

    status_pembayaran ENUM(
        'pending',
        'lunas',
        'gagal'
    ) DEFAULT 'pending',

    tanggal_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (booking_id)
    REFERENCES booking(id)
    ON DELETE CASCADE
);