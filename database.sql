CREATE DATABASE letter_system;

USE letter_system;

CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(255) NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255),
    role ENUM('admin','branch'),
    branch_id INT NULL
);

CREATE TABLE letters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ref_no VARCHAR(100),
    subject TEXT,
    sender_name VARCHAR(255),
    received_method VARCHAR(100),
    received_date DATE,
    branch_id INT,
    status VARCHAR(100),
    scan_copy VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



INSERT INTO users(username,password,role)
VALUES('admin',MD5('admin123'),'admin');