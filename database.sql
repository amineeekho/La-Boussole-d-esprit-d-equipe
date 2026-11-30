CREATE DATABASE IF NOT EXISTS `esprit_equipe_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `esprit_equipe_db`;

CREATE TABLE IF NOT EXISTS `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `group_name` VARCHAR(50) DEFAULT 'غير محدد'
);

CREATE TABLE IF NOT EXISTS `responsibles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `group_name` VARCHAR(50) NOT NULL,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `selected_seven` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `evaluations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `group_name` VARCHAR(50) NOT NULL,
    `student_id` INT NOT NULL,
    `q1` INT, `q2` INT, `q3` INT, `q4` INT, `q5` INT,
    `total` DECIMAL(5,2),
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

-- إدراج الأسماء الـ 18 الافتراضية
INSERT INTO `students` (`full_name`, `group_name`) VALUES
('ELMAKDARI AMINE', 'غير محدد'),
('AFOUD ABDELALI', 'غير محدد'),
('BOUTAKNIOUINE SALMA', 'غير محدد'),
('ELHAMDI WASSIM', 'غير محدد'),
('LAACHIR ACHOURA', 'غير محدد'),
('BOUIGADER FATIMA', 'غير محدد'),
('ELMAATAOUI IBTISSAM', 'غير محدد'),
('OULHAJ IMANE', 'غير محدد'),
('LAGOUIT ADAM', 'غير محدد'),
('ELMAATAOUI ASSIYA', 'غير محدد'),
('ELASRY FATIMA-ZAHRA', 'غير محدد'),
('ASSAKOU MOHAMMED', 'غير محدد'),
('FAIZI MALAK', 'غير محدد'),
('DARDAK FADOUA', 'غير محدد'),
('BENSAID KHADIJA', 'غير محدد'),
('CHAOUI ISMAIL', 'غير محدد'),
('ELGARTILI ADAM', 'غير محدد'),
('OUALI SOUFIYANE', 'غير محدد');