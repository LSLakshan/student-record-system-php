-- SQL to create the database and students table for Student Record Management System
-- Run this file in your MySQL client (e.g., via phpMyAdmin or `mysql -u root -p < database.sql`)

CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    course VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example data (optional)
-- INSERT INTO students (first_name, last_name, email, course) VALUES
-- ('Alice', 'Johnson', 'alice@example.com', 'Computer Science'),
-- ('Bob', 'Smith', 'bob@example.com', 'Mathematics');
