CREATE DATABASE IF NOT EXISTS maps CHARACTER SET utf8mb4;
USE maps;
CREATE TABLE seasons (year SMALLINT PRIMARY KEY, collection_status ENUM('collected','not_collected') NOT NULL, UNIQUE(year,collection_status));
INSERT INTO seasons VALUES (2016,'collected'),(2017,'collected'),(2018,'collected'),(2019,'collected'),(2020,'collected'),(2021,'collected'),(2022,'collected'),(2023,'collected'),(2024,'not_collected'),(2025,'collected'),(2026,'collected');
CREATE TABLE nets (id TINYINT PRIMARY KEY CHECK(id BETWEEN 1 AND 13));
INSERT INTO nets VALUES (1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12),(13);
CREATE TABLE collection_days (id INT AUTO_INCREMENT PRIMARY KEY, year SMALLINT NOT NULL, collection_status ENUM('collected','not_collected') NOT NULL DEFAULT 'collected' CHECK(collection_status='collected'), day_number TINYINT NOT NULL CHECK(day_number BETWEEN 1 AND 8), capture_date DATE NOT NULL, UNIQUE(year,day_number), UNIQUE(year,capture_date), CHECK(YEAR(capture_date)=year), FOREIGN KEY(year,collection_status) REFERENCES seasons(year,collection_status));
CREATE TABLE species (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE);
CREATE TABLE band_sizes (code VARCHAR(20) PRIMARY KEY);
-- Populate band_sizes only with client-approved codes; no scientific values are assumed.
CREATE TABLE birds (id INT AUTO_INCREMENT PRIMARY KEY, day_id INT NOT NULL, net_id TINYINT NOT NULL, species_id INT NOT NULL, capture_time TIME NOT NULL, band_number VARCHAR(50), band_size VARCHAR(20), age VARCHAR(30), sex VARCHAR(30), weight_g DECIMAL(10,3) CHECK(weight_g>0), wing_mm DECIMAL(10,3) CHECK(wing_mm>0), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(day_id) REFERENCES collection_days(id), FOREIGN KEY(net_id) REFERENCES nets(id), FOREIGN KEY(species_id) REFERENCES species(id), FOREIGN KEY(band_size) REFERENCES band_sizes(code));


-- Sprint 6 band-size and status values
INSERT IGNORE INTO band_sizes (code)
VALUES
('0'),
('0A'),
('1'),
('1A'),
('1A (ss)'),
('1B'),
('2'),
('3'),
('R'),
('U');
