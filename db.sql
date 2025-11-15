CREATE DATABASE hrms_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hrms_demo;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','employee') DEFAULT 'employee',
  department VARCHAR(100),
  phone VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password,role,department)
VALUES ('HR Admin','admin@company.test', 
'$2y$10$w4eN9XMEbNQ/1D5CE4OaYOVKu7rw6QxU7rlAaN7fVzT7H3DGxZz/O','admin','HR');
