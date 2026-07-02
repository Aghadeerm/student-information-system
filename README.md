# Student Information System (SIS)

A lightweight, secure, and responsive dynamic web application designed to manage student records efficiently. Built with modern backend validation practices and a clean user interface, this project demonstrates structured CRUD operations, relational database management, and essential web security standards.

---

## 🚀 Core Features

- **Full CRUD Operations:** Seamlessly Add, Read, Update, and Delete student records.
- **Advanced Data Table:** Integrated JQuery `DataTables` for instant client-side searching, pagination, and sorting.
- **Robust Security:** Fully protected against **SQL Injection** using MySQLi Prepared Statements (`prepare`, `bind_param`).
- **XSS Protection:** Secured user output rendering using `htmlspecialchars()`.
- **Server-Side Validation:** Validates data integrity (e.g., proper email formats, strict numerical boundaries for grades between 0-100).
- **Smart Error & Conflict Handling:** Intercepts database constraints (like duplicate email entry `Error 1062`) to provide clean, user-friendly feedback.
- **Sleek UI/UX Elements:** Interactive features including dynamic alert message fadeouts and URL state cleaning via JavaScript.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.x (Object-Oriented & Procedural blend)
- **Database:** MySQL / MariaDB (Structured with Primary and Unique keys)
- **Database Driver:** MySQLi (with automated error report suppression for custom production handling)
- **Frontend:** HTML5, CSS3, FontAwesome icons
- **Libraries:** jQuery, DataTables JS

---

## 📊 Database Schema

The system relies on a well-indexed `students` table within the `school_db` database:

| Column Name | Data Type | Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each student. |
| `full_name` | VARCHAR(100) | NOT NULL | Student's full name. |
| `email` | VARCHAR(100) | UNIQUE, NOT NULL | Unique email address per student. |
| `grade` | DECIMAL(4,2) | NOT NULL | Academic grade score (0.00 to 100.00). |
| `registration_date` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Automatic logging of student setup time. |

---

## ⚙️ Installation & Local Setup

Follow these simple steps to get the project running locally:

### 1. Prerequisites
Ensure you have a local server environment installed, such as **XAMPP**, **WampServer**, or **Laragon** (Runs on PHP 8.x and MySQL).

### 2. Clone and Move the Project
Clone this repository into your server's root directory (e.g., `xampp/htdocs/`):
```bash
git clone [https://github.com/Aghadeerm/student-information-system.git](https://github.com/Aghadeerm/student-information-system.git)

3. Database Import
Open phpMyAdmin (http://localhost/phpmyadmin/).

Create a new database named school_db.

Click on the Import tab, choose the provided school_db.sql dump file from this repository, and click Go.

4. Configuration
The database connection settings are located in config.php. Update the credentials if your local MySQL setup differs from the default root configuration:
PHP
$database['host'] = 'localhost';
$database['username'] = 'root';
$database['password'] = '';
$database['dbname'] = 'school_db';

Run the App
Open your browser and navigate to:
http://localhost/student-information-system/index.php

ecurity & Best Practices Highlighted
SQL Injection Prevention: ```php
$stmt = $conn->prepare("UPDATE students SET full_name=?, email=?, grade=? WHERE id=?");
$stmt->bind_param("ssdi", $full_name, $email, $grade, $student_id);

*Every dynamic query interacting with user inputs utilizes parameter binding to ensure security.*

State Clean-Up: Implemented window.history.replaceState to prevent annoying form re-submission alerts and persistent success banners when reloading the page.

Developed with 💻 by Aghadeer