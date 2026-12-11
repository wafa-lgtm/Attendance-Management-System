-- Berbache Wafaa - ISIL1
CREATE DATABASE IF NOT EXISTS attendance;
USE attendance;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    present TINYINT(1) DEFAULT 0,
    participated TINYINT(1) DEFAULT 0
);

INSERT INTO students (first_name, last_name)
VALUES
('Mohamed', 'Benali'),
('Yasmine', 'Bouzid'),
('Amine', 'Khelifi'),
('Amina', 'Mansouri'),
('Karim', 'Brahimi');
