# Library Management System

A web-based Library Management System developed using PHP and MySQL to manage library operations, student accounts, and book transactions.

## Features

- Student Registration and Login
- Admin Login and Dashboard
- Add, View and Delete Student Records
- Book Management
- Book Issue and Return Management
- Forgot Password using Security Questions
- Password Reset Functionality
- Database Integration

## Technologies Used

- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (XAMPP)
- **Database Management:** phpMyAdmin

## Project Structure

```text
Library-Management-System/
│
├── actions/
├── assets/
├── config/
├── pages/
├── database/
│   └── library_management.sql
├── README.md
└── .gitignore
```

## Installation and Setup

1. Install XAMPP.
2. Copy the project folder into `htdocs`.
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open phpMyAdmin.
5. Create a database for the project.
6. Import the provided SQL database file.
7. Update the database connection settings in `config/db.php`.
8. Open the project in your browser:

```text
http://localhost/Library-Management-System/
```

## Database

The project uses MySQL to store student information, login credentials, book details, and transaction records.

## Purpose

This project was developed to understand PHP-based web application development, database connectivity, CRUD operations, authentication, and library management workflows.

## Author

Vaishnavi Kelkar

**Academic Project – MCA**
