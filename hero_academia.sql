CREATE DATABASE IF NOT EXISTS hero_academia_updated;
USE hero_academia_updated;

DROP TABLE IF EXISTS grades;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS admins;

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    school_id VARCHAR(20) NOT NULL UNIQUE,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    birthdate DATE NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    year_level INT NOT NULL,
    course VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active'
);

CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    courses_handled VARCHAR(255) NOT NULL,
    classes_handled VARCHAR(255) NOT NULL,
    rank_name VARCHAR(50) NOT NULL,
    contact VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active'
);

CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20),
    description VARCHAR(150),
    lec_unit INT DEFAULT 3,
    lab_unit INT DEFAULT 0,
    credit_unit INT DEFAULT 3,
    section_name VARCHAR(50),
    schedule_time VARCHAR(100),
    room VARCHAR(50),
    teacher VARCHAR(100),
    status VARCHAR(30) DEFAULT 'Regular'
);

CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_code VARCHAR(20),
    subject_name VARCHAR(150),
    grade VARCHAR(10),
    remarks VARCHAR(30),
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

INSERT INTO teachers(teacher_id, fullname, courses_handled, classes_handled, rank_name, contact, status) VALUES
(1, 'Mr. Levi Ackerman', 'Computer Programming', 'BSIT 2B', 'Teacher I', 'levi@hero.edu', 'Active'),
(2, 'Ms. Hange Zoe', 'Routing and Switching', 'BSIT 1A, BSIT 2B', 'Master Teacher II', 'hange@hero.edu', 'Active'),
(3, 'Mr. Erwin Smith', 'Introduction to Computing', 'BSIT 1A', 'Professor I', 'erwin@hero.edu', 'Active');

INSERT INTO schedules(schedule_id, code, description, lec_unit, lab_unit, credit_unit, section_name, schedule_time, room, teacher, status) VALUES
(1, 'ITCC46', 'Information Management', 3, 0, 3, 'BSIT 2B', 'M 7:00am-10:00am', 'CISC R2', 'Mr. Levi Ackerman', 'Regular'),
(2, 'ITCC47', 'App Development', 3, 0, 3, 'BSIT 2B', 'T 7:00am-10:00am', 'CISC R3', 'Ms. Hange Zoe', 'Regular'),
(3, 'ITCC48', 'Operating Systems', 3, 0, 3, 'BSIT 2B', 'W 7:00am-10:00am', 'CISC R2', 'Mr. Erwin Smith', 'Regular'),
(4, 'IT53', 'Routing and Switching', 3, 0, 3, 'BSIT 2B', 'TH 7:00am-10:00am', 'CISC R5', 'Ms. Hange Zoe', 'Regular'),
(5, 'IT54', 'Web Systems and Tech', 3, 0, 3, 'BSIT 2B', 'F 7:00am-10:00am', 'CISC R2', 'Mr. Levi Ackerman', 'Regular');
