CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample records
INSERT INTO students
(student_number, first_name, last_name, email, course, year_level)
VALUES
('2404123', 'Richmond', 'Escopete',
 'juan@gmail.com', 'BS Information Technology', 1),

('2404124', 'Ken Anthony', 'Villena',
 'maria@gmail.com', 'BS Computer Science', 2),

('2404125', 'Tano', 'Ephraim Jay',
 'pedro@gmail.com', 'BS Information Technology', 3);