-- Create database
CREATE DATABASE IF NOT EXISTS mvp_db;
USE mvp_db;

-- Create table pembalap
CREATE TABLE IF NOT EXISTS pembalap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    tim VARCHAR(255) NOT NULL,
    negara VARCHAR(255) NOT NULL,
    poinMusim INT DEFAULT 0,
    jumlahMenang INT DEFAULT 0
);

-- Insert data
INSERT INTO pembalap (nama, tim, negara, poinMusim, jumlahMenang) VALUES
('Lewis Hamilton', 'Mercedes', 'United Kingdom', 347, 11),
('Max Verstappen', 'Red Bull', 'Netherlands', 335, 10),
('Valtteri Bottas', 'Mercedes', 'Finland', 203, 2),
('Sergio Perez', 'Red Bull', 'Mexico', 190, 1),
('Carlos Sainz', 'Ferrari', 'Spain', 150, 0),
('Daniel Ricciardo', 'McLaren', 'Australia', 115, 1),
('Charles Leclerc', 'Ferrari', 'Monaco', 95, 0),
('Lando Norris', 'McLaren', 'United Kingdom', 88, 0),
('Pierre Gasly', 'AlphaTauri', 'France', 75, 0),
('Fernando Alonso', 'Alpine', 'Spain', 65, 0);

-- Create table sirkuit
CREATE TABLE IF NOT EXISTS sirkuit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    lokasi VARCHAR(255) NOT NULL,
    panjang DECIMAL(5,2) DEFAULT 0.00,
    kapasitas INT DEFAULT 0,
    tahunDibangun INT DEFAULT 0
);

-- Insert data sirkuit
INSERT INTO sirkuit (nama, lokasi, panjang, kapasitas, tahunDibangun) VALUES
('Silverstone Circuit', 'Silverstone, United Kingdom', 5.89, 150000, 1948),
('Monza', 'Monza, Italy', 5.79, 119000, 1922),
('Suzuka International Racing Course', 'Suzuka, Japan', 5.81, 155000, 1962),
('Circuit de Monaco', 'Monte Carlo, Monaco', 3.34, 37000, 1929),
('Circuit de Spa-Francorchamps', 'Spa, Belgium', 7.00, 70000, 1921),
('Interlagos', 'São Paulo, Brazil', 4.31, 120000, 1940),
('Marina Bay Street Circuit', 'Singapore', 5.07, 108000, 2008),
('Yas Marina Circuit', 'Abu Dhabi, UAE', 5.55, 60000, 2009);