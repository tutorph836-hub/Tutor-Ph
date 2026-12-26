CREATE DATABASE IF NOT EXISTS tutorlink_db;
USE tutorlink_db;

-- Table para sa mga Users (Student, Tutor, Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'tutor', 'admin') NOT NULL DEFAULT 'student',
    educational_background TEXT,
    skills TEXT,
    points INT DEFAULT 0,
    badge VARCHAR(50) DEFAULT 'Newbie',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table para sa Create Tutoring Post
CREATE TABLE IF NOT EXISTS tutoring_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT NOT NULL,
    headline VARCHAR(255) NOT NULL,
    photo_path VARCHAR(255),
    subject_focus VARCHAR(100) NOT NULL,
    grade_level VARCHAR(50) NOT NULL,
    rate_per_hour DECIMAL(10, 2) NOT NULL,
    mode VARCHAR(100) NOT NULL,
    area_location VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table para sa Report Account to Admin
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reported_user_id INT NOT NULL,
    reporter_user_id INT NOT NULL,
    reason VARCHAR(150) NOT NULL,
    additional_details TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
