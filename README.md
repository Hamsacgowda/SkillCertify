# SkillCertify - Certification Management System

SkillCertify is a comprehensive platform for managing quizzes, certificates, and user performance. It allows administrators to create quizzes, manage questions, and track user results, while users can take quizzes, earn certificates, and view their progress.

## Features

- **User Authentication**: Secure login and registration for users and administrators.
- **Admin Dashboard**: Overview of total users, quizzes, attempts, and revenue.
- **Quiz Management**: Admins can create, delete, and manage quizzes and questions.
- **Payment Integration**: Simulation of payment processing for quizzes (Test Mode).
- **Certificate Generation**: Automatic certificate issuance upon passing a quiz.
- **User Dashboard**: Users can track their quiz attempts and download certificates.
- **Reviews**: Users can rate and review quizzes they have taken.

## Technology Stack

- **Backend**: PHP (MVC Architecture)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5, Font Awesome 6
- **PDF Generation**: TCPDF

## Installation

1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/yourusername/SkillCertify.git
    ```
2.  **Move to XAMPP htdocs**:
    Ensure the project folder is located at `C:\xampp\htdocs\SkillCertify`.
3.  **Database Configuration**:
    - Open XAMPP Control Panel and start **Apache** and **MySQL**.
    - Open `phpMyAdmin` (http://localhost/phpmyadmin).
    - Create a new database named `skillcertify`.
    - Import the SQL file located at `sql/schema.sql`.
4.  **Configuration**:
    - Update `config/config.php` if your MySQL port or password differs from the default.
5.  **Access the Application**:
    Navigate to `http://localhost/SkillCertify/` in your browser.

## Admin Credentials

- **Admin Login Page**: `index.php?page=admin_login`
- **Email**: `admin@skillcertify.com`
- **Password**: `admin123`

## Directory Structure

- `/assets`: CSS, JS, and Images.
- `/config`: Database connection and global settings.
- `/controllers`: Application logic and request handling.
- `/core`: Core system files (Auth, Router).
- `/models`: Database interaction logic.
- `/sql`: Database schema and seed data.
- `/views`: Frontend templates and layouts.

## License

This project is licensed under the MIT License.


http://localhost/SkillCertify/index.php?page=admin_login