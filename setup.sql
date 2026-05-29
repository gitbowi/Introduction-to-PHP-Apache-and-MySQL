CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL,
    email VARCHAR(100) NOT NULL
);

INSERT INTO students (firstname, lastname, course, year_level, email) VALUES
('Juan', 'Dela Cruz', 'BSIT', 2, 'juan@example.com'),
('Maria', 'Santos', 'BSCS', 3, 'maria@example.com'),
('Pedro', 'Reyes', 'BSIS', 1, 'pedro@example.com');
