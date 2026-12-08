-- ============================================================
-- Hostel Complaint Management System
-- Database Schema
-- SSN College of Engineering
-- ============================================================

CREATE DATABASE IF NOT EXISTS `hostel_complaint_system`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `hostel_complaint_system`;

-- ------------------------------------------------------------
-- 1. Table structure for table `users`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('student', 'staff', 'warden', 'admin') NOT NULL DEFAULT 'student',
    `department` VARCHAR(50) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_users_role` (`role`),
    INDEX `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Table structure for table `authorized_staff`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `authorized_staff` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `role` VARCHAR(20) NOT NULL DEFAULT 'staff',
    `department` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_staff_email` (`email`),
    INDEX `idx_staff_department` (`department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Table structure for table `authorized_wardens`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `authorized_wardens` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_warden_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Table structure for table `complaints`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `complaints` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `complaint_id` VARCHAR(50) NOT NULL UNIQUE,
    `student_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `hostel_block` VARCHAR(50) NOT NULL,
    `room_no` VARCHAR(50) NOT NULL,
    `contact_no` VARCHAR(20) NOT NULL,
    `preferred_time` DATETIME NOT NULL,
    `department` VARCHAR(50) NOT NULL,
    `priority` ENUM('Critical', 'High', 'Medium', 'Low') NOT NULL DEFAULT 'Low',
    `image` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('Submitted', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Submitted',
    `assigned_staff_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_complaints_student` (`student_id`),
    INDEX `idx_complaints_status` (`status`),
    INDEX `idx_complaints_category` (`category`),
    INDEX `idx_complaints_staff` (`assigned_staff_id`),
    INDEX `idx_complaints_created_at` (`created_at`),
    CONSTRAINT `fk_complaints_student`
        FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_complaints_staff`
        FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Table structure for table `feedback`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `feedback` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `complaint_id` INT NOT NULL UNIQUE,
    `rating` TINYINT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `comment` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_feedback_complaint` (`complaint_id`),
    CONSTRAINT `fk_feedback_complaint`
        FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Table structure for table `staff_attendance`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `staff_attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `staff_id` INT NOT NULL,
    `attendance_date` DATE NOT NULL,
    `status` ENUM('Present', 'On Leave') NOT NULL DEFAULT 'Present',
    `check_in_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_staff_date` (`staff_id`, `attendance_date`),
    CONSTRAINT `fk_staff_attendance_user`
        FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Seed Data: Default Administrator Account
-- Default Password: Admin@123
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`, `role`, `department`)
VALUES (
    'System Admin',
    'admin@ssn.edu.in',
    '$2y$10$2Bi97yJadzx.izZ/H2NLnudGENHCoH4PKXaQiVje4HW6P8prwtxkC',
    'admin',
    NULL
)
ON DUPLICATE KEY UPDATE `email` = `email`;

-- ------------------------------------------------------------
-- Seed Data: Sample Authorized Staff & Warden
-- ------------------------------------------------------------
INSERT INTO `authorized_wardens` (`email`)
VALUES ('warden@ssn.edu.in')
ON DUPLICATE KEY UPDATE `email` = `email`;

INSERT INTO `authorized_staff` (`email`, `role`, `department`)
VALUES 
    ('electrician@ssn.edu.in', 'staff', 'Electrical'),
    ('plumber@ssn.edu.in', 'staff', 'Plumbing'),
    ('network@ssn.edu.in', 'staff', 'Internet'),
    ('carpenter@ssn.edu.in', 'staff', 'Furniture'),
    ('cleaner@ssn.edu.in', 'staff', 'Cleaning')
ON DUPLICATE KEY UPDATE `email` = `email`;

