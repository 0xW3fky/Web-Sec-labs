CREATE DATABASE IF NOT EXISTS banksync;
USE banksync;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10,2) NOT NULL DEFAULT 1000.00
);

CREATE TABLE csrf_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, email, password, balance) VALUES
('user1', 'user1@bank.com', '$2b$12$lTR4PliUl62THatnedc8nOqdP0VE0OltcBSSHtPWJhqNI67ONOIw6', 1000.00),
('user2', 'user2@bank.com', '$2b$12$QsPZdjtj7UHfYAUbTgJ.U.RRu0pGcE6jm98G2Bp/t9t7ymkqYeB1O', 1000.00);