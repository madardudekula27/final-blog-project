-- Create Database
CREATE DATABASE IF NOT EXISTS blog_db;

USE blog_db;

-- -----------------------------
-- Users Table
-- -----------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------
-- Posts Table
-- -----------------------------
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
);

-- -----------------------------
-- Default Admin User
-- Email: admin@gmail.com
-- Password: admin123
-- -----------------------------
INSERT INTO users (name, email, password, role)
VALUES (
'Administrator',
'admin@gmail.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9l4u5Qb7Qm6z4M8vH5uJ2K',
'admin'
);

-- -----------------------------
-- Sample Editor User
-- Email: editor@gmail.com
-- Password: editor123
-- -----------------------------
INSERT INTO users (name, email, password, role)
VALUES (
'Editor',
'editor@gmail.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9l4u5Qb7Qm6z4M8vH5uJ2K',
'editor'
);

-- -----------------------------
-- Sample Posts
-- -----------------------------
INSERT INTO posts (title, content, user_id)
VALUES
(
'Welcome to Blog Management',
'This is the first sample blog post created for the Final Project.',
1
),
(
'PHP CRUD Operations',
'This project demonstrates Create, Read, Update and Delete operations using PHP and MySQL.',
1
),
(
'Search and Pagination',
'This project also includes search functionality and pagination for better user experience.',
2
);