-- Run this entire file in phpMyAdmin
CREATE DATABASE IF NOT EXISTS student_management;

USE student_management;

CREATE TABLE IF NOT EXISTS students (
    student_id   INT(11)      NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    course       VARCHAR(100) NOT NULL,
    phone        VARCHAR(20)  NOT NULL,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional sample data
INSERT INTO students (student_name, email, course, phone) VALUES
('Alice Johnson', 'alice@example.com', 'Computer Science', '012-3456789'),
('Bob Smith',     'bob@example.com',   'Data Science',     '011-9876543'),
('Chloe Rahman',  'chloe@example.com', 'Cybersecurity',    '013-1112233');