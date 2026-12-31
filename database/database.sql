CREATE DATABASE IF NOT EXISTS covoitgo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE covoitgo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('conducteur', 'passager') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT NOT NULL,
    city_from VARCHAR(30) NOT NULL,
    city_to VARCHAR(30) NOT NULL,
    trip_date DATE NOT NULL,
    trip_time TIME NOT NULL,
    price DECIMAL(8,2) NOT NULL CHECK (price > 0),
    seats INT NOT NULL CHECK (seats > 0),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    seats_booked INT NOT NULL CHECK (seats_booked > 0),
    status ENUM('pending', 'confirmed', 'refused') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Mot de passe de tous les comptes de test : 123456
INSERT INTO users (id, name, email, phone, password, role) VALUES
    (1, 'Youssef Amrani', 'youssef@covoitgo.test', '0612345678', '$2y$10$0W3hcGu8Djt1K4b.961pMu0kI1p5zAtuZ1k8aDvsH9wUM2P81RIN2', 'conducteur'),
    (2, 'Nadia Fassi',    'nadia@covoitgo.test',   '0623456789', '$2y$10$0W3hcGu8Djt1K4b.961pMu0kI1p5zAtuZ1k8aDvsH9wUM2P81RIN2', 'conducteur'),
    (3, 'Salma Idrissi',  'salma@covoitgo.test',   '0634567890', '$2y$10$0W3hcGu8Djt1K4b.961pMu0kI1p5zAtuZ1k8aDvsH9wUM2P81RIN2', 'passager'),
    (4, 'Omar Tazi',      'omar@covoitgo.test',    '0645678901', '$2y$10$0W3hcGu8Djt1K4b.961pMu0kI1p5zAtuZ1k8aDvsH9wUM2P81RIN2', 'passager'),
    (5, 'Karim Benali',   'karim@covoitgo.test',   '0656789012', '$2y$10$0W3hcGu8Djt1K4b.961pMu0kI1p5zAtuZ1k8aDvsH9wUM2P81RIN2', 'passager');

INSERT INTO trips (id, driver_id, city_from, city_to, trip_date, trip_time, price, seats) VALUES
    (1, 1, 'Casablanca', 'Marrakech', '2027-01-03', '08:30:00', 80.00, 3),
    (2, 1, 'Casablanca', 'Rabat',     '2027-01-05', '07:30:00', 40.00, 4),
    (3, 2, 'Fès',        'Casablanca','2027-01-06', '14:00:00', 90.00, 4),
    (4, 2, 'Rabat',      'Tanger',    '2027-01-09', '09:00:00', 70.00, 3),
    (5, 1, 'Marrakech',  'Agadir',    '2027-01-10', '10:00:00', 100.00, 2);

INSERT INTO reservations (trip_id, passenger_id, seats_booked, status) VALUES
    (1, 3, 2, 'confirmed'),
    (1, 4, 1, 'pending'),
    (2, 3, 1, 'confirmed'),
    (3, 5, 2, 'pending'),
    (4, 4, 1, 'refused'),
    (5, 3, 1, 'confirmed');