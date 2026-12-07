Student Management System

A simple web-based Student Management System developed using PHP, MySQL, HTML, and CSS. This system allows users to register students and view their records.

Features
Add/Register new students.
View all registered students.
Validate student information.
Prevent duplicate student numbers.
Display success and error messages.
Store student records in a MySQL database.
Secure database queries using PDO prepared statements.
Technologies Used
PHP
MySQL
HTML5
CSS3
PDO (PHP Data Objects)
Project Structure
text
student-management-system/
│
├── assets/
│   └── css/
│       └── style.css
│
├── db.php
├── index.php
├── create.php
└── README.md

Database Setup
Open phpMyAdmin.
Create a database named student_db.
Execute the following SQL query to create the students table:
sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    course VARCHAR(150) NOT NULL,
    year_level INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Database Configuration

Update the database settings in db.php if necessary.

php
$host = "localhost";
$port = "3307";
$dbname = "student_db";
$username = "root";
$password = "";

How to Run
Install XAMPP or another local PHP and MySQL development environment.
Start Apache and MySQL.
Place the project folder inside your server's htdocs directory.
Create the student_db database.
Import or execute the SQL table creation query.
Make sure the MySQL port matches the configuration in db.php.
Open your browser and visit:
text
http://localhost/student-management-system/

Available Pages
File	Description
index.php	Displays all registered student records.
create.php	Contains the student registration form and validation.
db.php	Handles the database connection.
Author
