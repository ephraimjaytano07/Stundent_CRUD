# Student Management System

A simple web-based system for managing student records using PHP and MySQL.

## Features

- Add new student records.
- View all student records.
- Edit student information.
- Delete student records.
- Validate student information.
- Prevent duplicate student numbers.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- PDO

## Project Structure

```text
student-management-system/
│
├── assets/
│   └── css/
│       └── style.css
│
├── database/
│   └── project.sql
│
├── create.php
├── edit.php
├── delete.php
├── db.php
├── index.php
└── README.md
```

## Database Setup

1. Open XAMPP and start Apache and MySQL.
2. Open phpMyAdmin.
3. Create a database named `student_db`.
4. Import the `project.sql` file from the database folder.

## How to Run

1. Place the project folder inside the XAMPP `htdocs` folder.
2. Make sure Apache and MySQL are running.
3. Check the database settings in `db.php`.
4. Open your browser.
5. Visit:

```text
http://localhost/student-management-system/
```

## Available Pages

| File | Description |
|---|---|
| `index.php` | Displays student records. |
| `create.php` | Adds a new student. |
| `edit.php` | Updates student information. |
| `delete.php` | Deletes a student record. |
| `db.php` | Connects to the database. |

## Author

Student Management System Project
