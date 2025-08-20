-- Create database
CREATE DATABASE IF NOT EXISTS blog_api;
USE blog_api;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Sample user (password is: 123456)
INSERT INTO users (name, email, password) VALUES
('Test User', 'test@example.com', '$2y$10$A3cA/nBIkvRkXTFoKwWZZOGlRe2Amn8OQ8IhChIZ0Yidp8wThgdiS');

-- Authors table
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL
);

-- Sample authors
INSERT INTO authors (name, email) VALUES
('Author One', 'author1@example.com'),
('Author Two', 'author2@example.com');

-- Posts table
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    FOREIGN KEY (author_id) REFERENCES authors(id)
);

-- Sample posts
INSERT INTO posts (author_id, title, content) VALUES
(1, 'First Post', 'This is the content of the first post'),
(1, 'Second Post', 'This is the content of the second post'),
(2, 'Another Author Post', 'Content by author two');
