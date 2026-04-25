CREATE DATABASE IF NOT EXISTS warehouse;
USE warehouse;

CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0
);

INSERT INTO materials (name, unit, quantity, price) VALUES
('Цемент М500', 'мешок', 150, 350.00),
('Песок строительный', 'т', 45.5, 1200.00),
('Кирпич красный', 'шт', 5000, 12.50),
('Доска обрезная', 'м³', 12, 9500.00),
('Гвозди 100мм', 'кг', 80, 110.00);