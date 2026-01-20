# clinic-system
📘 Appointment Booking System (Native PHP)

A simple Appointment Booking System built using Native PHP, MySQL, and HTML/CSS — without any frameworks or JavaScript.
Designed to help beginners understand PHP backend logic, sessions, authentication, and database CRUD operations.

✨ Features
👤 User Features

Register and login

Book appointment (date & time)

View appointment status

Prevent duplicate time-slot booking

🛠 Admin Features

Login to admin dashboard

View all appointments

Approve or reject requests

🔐 Security Features

Password hashing (password_hash)

Prepared SQL statements

Session authentication

Role-based access control

🧠 Technology Stack
Layer	Technology
Backend	PHP (Native)
Database	MySQL
Frontend	HTML + CSS
Server	Apache (XAMPP/WAMP)
Security	Sessions, password hashing, prepared statements
🗂 Folder Structure
appointment-system/
│
├── config/
│   └── database.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── user/
│   └── book_appointment.php
│
├── admin/
│   └── manage_appointments.php
│
└── index.php

🧩 Database Schema
ERD
+-------------+         +-------------------+
|   users     |   1   n |   appointments    |
+-------------+---------+-------------------+
| id (PK)     |         | id (PK)           |
| name        |         | user_id (FK)      |
| email       |         | date              |
| password    |         | time              |
| role        |         | status            |
+-------------+         +-------------------+

SQL Setup
CREATE DATABASE appointment_db;

USE appointment_db;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100) UNIQUE,
password VARCHAR(255),
role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE appointments (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
date DATE,
time TIME,
status ENUM('pending','approved','rejected') DEFAULT 'pending',
FOREIGN KEY (user_id) REFERENCES users(id)
);

🚀 How to Run the Project

Install XAMPP or WAMP

Start Apache and MySQL

Import the SQL file or run the SQL code above

Copy project folder into:

htdocs/ (for XAMPP)
www/ (for WAMP)


Open the project in browser:

http://localhost/appointment-system/

🔧 Key Files Explained
🔹 config/database.php

Handles PDO database connection.

$conn = new PDO("mysql:host=localhost;dbname=appointment_db", "root", "");

🔹 auth/register.php

Creates new users with hashed passwords.

$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

🔹 auth/login.php

Authenticates user and creates sessions.

if (password_verify($password, $user["password"])) {
$_SESSION["user_id"] = $user["id"];
$_SESSION["role"] = $user["role"];
}

🔹 user/book_appointment.php

Prevents double booking by checking selected date/time.

$check = $conn->prepare("SELECT * FROM appointments WHERE date=? AND time=?");

🔹 admin/manage_appointments.php

Admin approves/rejects appointments.

$conn->query("UPDATE appointments SET status='approved' WHERE id=$id");

🔄 System Flow Diagram
User → Register → Login → Book Appointment
↓
Session
↓
Role Check → User → book_appointment.php
Admin → manage_appointments.php

🧪 Testing Checklist
Test	Expected Result
Register	User inserted into DB
Login	Session created
Book same slot twice	Error: already booked
Admin approve	Status changes to "approved"
Admin reject	Status changes to "rejected"
📌 Future Improvements

Email notifications

Admin dashboard with charts

User appointment history

Multiple service providers

AJAX-based live availability

🤝 Contributing

Pull requests are welcome.
For major changes, please open an issue first to discuss.

📜 License

This project is open-source and free for learning purposes.