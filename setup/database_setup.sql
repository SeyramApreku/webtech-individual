-- Database setup for Attendance Management System
-- Activity 03 - Individual Implementation

-- Create database
CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;

-- Create users table (faculty/admin only)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'faculty') NOT NULL DEFAULT 'faculty',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create students table (non-login)
CREATE TABLE IF NOT EXISTS students (
    student_id VARCHAR(16) PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

-- Create courses table (owned by faculty via faculty_intern_id)
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(255) NOT NULL,
    faculty_intern_id INT NOT NULL,
    semester VARCHAR(50),
    year INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_intern_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS enrollments (
    course_id INT NOT NULL,
    student_id VARCHAR(16) NOT NULL,
    enrollment_type ENUM('regular', 'audit', 'observer') DEFAULT 'regular',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Create attendance table
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'absent',
    notes TEXT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Seed faculty/admin accounts only
INSERT INTO users (name, email, password, role) VALUES
('Ama Mensima', 'fi1@ashesi.edu.gh', 'password123', 'faculty'),
('Kojo Owusu', 'fi2@ashesi.edu.gh', 'password234', 'faculty'),
('Admin User', 'admin@ashesi.edu.gh', 'admin123', 'admin');

-- Seed students roster (non-login)
INSERT INTO students (student_id, name) VALUES
('S001', 'Kwesi Yeboah'),
('S002', 'Akua Mensah'),
('S003', 'Yaw Asante'),
('S004', 'Abena Owusu'),
('S011', 'Kofi Boakye'),
('S012', 'Esi Agyeman'),
('S021', 'Kojo Anane'),
('S022', 'Afia Serwaa');

INSERT INTO courses (course_code, course_name, faculty_intern_id, semester, year) VALUES
('CS101', 'Intro to Programming', 1, 'Fall', 2025),
('CS202', 'Data Structures', 1, 'Fall', 2025),
('CS303', 'Databases', 2, 'Fall', 2025);

INSERT INTO enrollments (course_id, student_id, enrollment_type) VALUES
(1, 'S001', 'regular'),
(1, 'S002', 'audit'),
(1, 'S003', 'observer'),
(2, 'S004', 'regular'),
(2, 'S011', 'audit'),
(3, 'S012', 'regular'),
(3, 'S021', 'observer'),
(2, 'S022', 'regular');

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
-- Optional attendance indexes will be added if/when attendance is created
