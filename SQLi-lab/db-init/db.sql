CREATE DATABASE IF NOT EXISTS sqli_lab;
USE sqli_lab;

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
);

INSERT INTO products (name, price, description) VALUES
('Wireless Mouse', 250.00, 'Comfortable wireless mouse for daily use'),
('Mechanical Keyboard', 950.00, 'Mechanical keyboard with RGB lighting'),
('USB-C Hub', 400.00, 'USB-C hub with seven ports'),
('27-inch Monitor', 4200.00, '27-inch 2K resolution monitor'),
('Laptop Stand', 300.00, 'Foldable laptop stand');

CREATE TABLE flag (
    id INT PRIMARY KEY AUTO_INCREMENT,
    flag VARCHAR(100) NOT NULL
);

INSERT INTO flag (flag) VALUES
('flag{sqli_lab_master}');