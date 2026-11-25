-- Pradinė reliacinės duomenų bazės struktūra (MySQL / MariaDB).
CREATE DATABASE IF NOT EXISTS korepetitoriaus_svetaine
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE korepetitoriaus_svetaine;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'tutor') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tutor_profiles (
    user_id INT UNSIGNED PRIMARY KEY,
    bio TEXT NOT NULL,
    experience_years SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CHECK (experience_years <= 80)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tutor_subjects (
    tutor_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    min_grade TINYINT UNSIGNED NOT NULL,
    max_grade TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (tutor_id, subject_id),
    FOREIGN KEY (tutor_id) REFERENCES tutor_profiles(user_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    CHECK (price >= 0),
    CHECK (min_grade >= 1 AND max_grade <= 12 AND min_grade <= max_grade)
) ENGINE=InnoDB;

-- Lentelė būsimai rezervavimo funkcijai. Dar nėra naudojama PHP puslapiuose.
CREATE TABLE IF NOT EXISTS lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NULL,
    starts_at DATETIME NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    status ENUM('available', 'booked', 'completed') NOT NULL DEFAULT 'available',
    FOREIGN KEY (tutor_id, subject_id) REFERENCES tutor_subjects(tutor_id, subject_id) ON DELETE RESTRICT,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE RESTRICT,
    UNIQUE (tutor_id, starts_at),
    UNIQUE (student_id, starts_at),
    CHECK (price >= 0),
    CHECK (MINUTE(starts_at) = 0 AND SECOND(starts_at) = 0),
    CHECK ((status = 'available' AND student_id IS NULL) OR
           (status IN ('booked', 'completed') AND student_id IS NOT NULL))
) ENGINE=InnoDB;
