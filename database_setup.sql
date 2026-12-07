CREATE DATABASE IF NOT EXISTS bim_lab;
USE bim_lab;

CREATE TABLE IF NOT EXISTS simple_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    `rank` INT NOT NULL,
    status TINYINT DEFAULT 1,
    image VARCHAR(255) NULL,
    created_by VARCHAR(100),
    updated_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    duration VARCHAR(50),
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    course_id INT,
    fee DECIMAL(10,2),
    rollno VARCHAR(50),
    phone VARCHAR(20),
    address VARCHAR(255),
    dob DATE,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_courses FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sub1 DECIMAL(5,2),
    sub2 DECIMAL(5,2),
    sub3 DECIMAL(5,2)
);

INSERT INTO courses (title, duration)
SELECT 'BIM', '4 Years'
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = 'BIM');

INSERT INTO marks (name, sub1, sub2, sub3)
SELECT 'Anurag Jha', 85, 78, 90
WHERE NOT EXISTS (SELECT 1 FROM marks WHERE name = 'Anurag Jha');

INSERT INTO marks (name, sub1, sub2, sub3)
SELECT 'Ram Sharma', 65, 70, 75
WHERE NOT EXISTS (SELECT 1 FROM marks WHERE name = 'Ram Sharma');

INSERT INTO marks (name, sub1, sub2, sub3)
SELECT 'Sita Sharma', 45, 55, 60
WHERE NOT EXISTS (SELECT 1 FROM marks WHERE name = 'Sita Sharma');
