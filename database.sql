-- Database: hrd_management
CREATE DATABASE IF NOT EXISTS hrd_management;
USE hrd_management;

-- Table: admin_hrd
CREATE TABLE IF NOT EXISTS admin_hrd (
    id_hrd INT AUTO_INCREMENT PRIMARY KEY,
    nama_hrd VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_wa VARCHAR(20),
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    delete_at TIMESTAMP NULL
);

-- Table: pegawai
CREATE TABLE IF NOT EXISTS pegawai (
    id_pegawai INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(50) NOT NULL UNIQUE,
    nama_pegawai VARCHAR(100) NOT NULL,
    alamat_ktp TEXT,
    domisili TEXT,
    no_wa VARCHAR(20),
    email VARCHAR(100),
    jabatan VARCHAR(100),
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    status ENUM('Aktif', 'Non-Aktif') DEFAULT 'Aktif',
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: training
CREATE TABLE IF NOT EXISTS training (
    id_training INT AUTO_INCREMENT PRIMARY KEY,
    nama_training VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    kategori VARCHAR(100),
    durasi VARCHAR(50),
    penyelenggara VARCHAR(100)
);

-- Table: training_pegawai
CREATE TABLE IF NOT EXISTS training_pegawai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pegawai INT NOT NULL,
    id_training INT NOT NULL,
    status ENUM('Pending', 'On Progress', 'Selesai', 'Gagal') DEFAULT 'Pending',
    score INT,
    sertifikat VARCHAR(255),
    tgl_mulai DATE,
    tgl_selesai DATE,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai) ON DELETE CASCADE,
    FOREIGN KEY (id_training) REFERENCES training(id_training) ON DELETE CASCADE
);

-- Table: cuti
CREATE TABLE IF NOT EXISTS cuti (
    id_cuti INT AUTO_INCREMENT PRIMARY KEY,
    jenis_cuti VARCHAR(100) NOT NULL
);

-- Table: pegawai_cuti
CREATE TABLE IF NOT EXISTS pegawai_cuti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cuti INT NOT NULL,
    id_pegawai INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    tgl_pengajuan DATE NOT NULL,
    jml_hari INT NOT NULL,
    keterangan TEXT,
    status ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
    disetujui_oleh VARCHAR(100),
    tgl_disetujui DATE,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    delete_at TIMESTAMP NULL,
    FOREIGN KEY (id_cuti) REFERENCES cuti(id_cuti) ON DELETE CASCADE,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai) ON DELETE CASCADE
);

-- Table: pensiun
CREATE TABLE IF NOT EXISTS pensiun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pegawai INT NOT NULL,
    tgl_pensiun DATE NOT NULL,
    status ENUM('Rencana', 'Proses', 'Selesai') DEFAULT 'Rencana',
    catatan TEXT,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delete_at TIMESTAMP NULL,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai) ON DELETE CASCADE
);

-- Insert default admin
INSERT INTO admin_hrd (nama_hrd, email, password, no_wa) VALUES
('Admin HRD', 'admin@hrd.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08123456789'); -- password: password

-- Insert sample data for cuti types
INSERT INTO cuti (jenis_cuti) VALUES
('Cuti Tahunan'),
('Cuti Sakit'),
('Cuti Melahirkan'),
('Cuti Penting');

-- Insert sample pegawai
INSERT INTO pegawai (nik, nama_pegawai, alamat_ktp, domisili, no_wa, email, jabatan, jenis_kelamin, status) VALUES
('1234567890', 'John Doe', 'Jl. Merdeka No. 123', 'Jakarta', '081234567890', 'john@example.com', 'Manager', 'L', 'Aktif'),
('0987654321', 'Jane Smith', 'Jl. Sudirman No. 456', 'Bandung', '081234567891', 'jane@example.com', 'Staff', 'P', 'Aktif'),
('1122334455', 'Bob Wilson', 'Jl. Gatot Subroto No. 789', 'Surabaya', '081234567892', 'bob@example.com', 'Supervisor', 'L', 'Aktif');

-- Insert sample training
INSERT INTO training (nama_training, deskripsi, kategori, durasi, penyelenggara) VALUES
('Leadership Training', 'Training kepemimpinan untuk manajer', 'Soft Skill', '3 Hari', 'PT Training Indonesia'),
('Technical Workshop', 'Workshop teknis untuk staff IT', 'Technical', '2 Hari', 'Tech Academy'),
('Customer Service Excellence', 'Pelatihan layanan pelanggan', 'Soft Skill', '1 Hari', 'Service Pro');

-- Insert sample training pegawai
INSERT INTO training_pegawai (id_pegawai, id_training, status, tgl_mulai, tgl_selesai, score) VALUES
(1, 1, 'Selesai', '2024-01-15', '2024-01-17', 85),
(2, 3, 'On Progress', '2024-01-20', '2024-01-20', NULL),
(3, 2, 'Pending', '2024-02-01', '2024-02-02', NULL);

-- Insert sample pegawai cuti
INSERT INTO pegawai_cuti (id_cuti, id_pegawai, tgl_mulai, tgl_selesai, tgl_pengajuan, jml_hari, keterangan, status) VALUES
(1, 1, '2024-02-01', '2024-02-05', '2024-01-20', 5, 'Liburan keluarga', 'Disetujui'),
(2, 2, '2024-01-25', '2024-01-26', '2024-01-24', 2, 'Sakit demam', 'Pending'),
(1, 3, '2024-03-01', '2024-03-07', '2024-02-15', 7, 'Cuti tahunan', 'Pending');

-- Insert sample pensiun
INSERT INTO pensiun (id_pegawai, tgl_pensiun, status, catatan) VALUES
(1, '2026-12-31', 'Rencana', 'Pensiun normal');
