CREATE DATABASE IF NOT EXISTS hasna_farm
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hasna_farm;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier', 'manager') NOT NULL DEFAULT 'cashier',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_code VARCHAR(32) NULL,
    user_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    service VARCHAR(120) NOT NULL,
    date_visit DATE NOT NULL,
    date_end DATE NULL,
    persons INT UNSIGNED NOT NULL,
    status ENUM('pending', 'in_discussion', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reservations_phone (phone),
    INDEX idx_reservations_date_visit (date_visit),
    INDEX idx_reservations_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cash_register (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_method ENUM('cash', 'mobile_money', 'agency') NOT NULL DEFAULT 'cash',
    received_by VARCHAR(120) NOT NULL,
    validated_by VARCHAR(120) NULL,
    status ENUM('pending', 'validated') NOT NULL DEFAULT 'pending',
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cash_register_reservation_id (reservation_id),
    INDEX idx_cash_register_status (status),
    INDEX idx_cash_register_created_at (created_at),
    CONSTRAINT fk_cash_register_reservation
        FOREIGN KEY (reservation_id)
        REFERENCES reservations(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(120) NOT NULL,
    user VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_logs_action (action),
    INDEX idx_logs_user (user),
    INDEX idx_logs_created_at (created_at)
) ENGINE=InnoDB;

ALTER TABLE reservations
    ADD COLUMN IF NOT EXISTS reservation_code VARCHAR(32) NULL AFTER id;

UPDATE reservations
SET reservation_code = CONCAT('HF-', DATE_FORMAT(created_at, '%Y%m%d'), '-', LPAD(id, 6, '0'))
WHERE reservation_code IS NULL OR reservation_code = '';

CREATE UNIQUE INDEX IF NOT EXISTS idx_reservations_code ON reservations(reservation_code);

ALTER TABLE cash_register
    ADD COLUMN IF NOT EXISTS validated_by VARCHAR(120) NULL AFTER received_by;

ALTER TABLE cash_register
    ADD COLUMN IF NOT EXISTS validated_at TIMESTAMP NULL AFTER status;

UPDATE cash_register
SET validated_by = COALESCE(validated_by, received_by),
    validated_at = COALESCE(validated_at, created_at)
WHERE status = 'validated';

UPDATE services SET name = 'Piscine & détente' WHERE name = 'Piscine & detente';
UPDATE services SET name = 'Événements privés' WHERE name = 'Evenements prives';
UPDATE services SET name = 'Hébergement (bungalows)' WHERE name = 'Hebergement (bungalows)';

INSERT INTO services (name, description, price) VALUES
('Visite de la ferme', 'Découvrez les espaces agricoles, les cultures et les activités quotidiennes de HASNA FARM.', 10.00),
('Restaurant', 'Profitez de repas simples et frais inspirés des produits de la ferme dans un cadre naturel.', 25.00),
('Piscine & détente', 'Accédez à un espace calme pour vous relaxer, nager et passer un moment en famille.', 15.00),
('Événements privés', 'Organisez anniversaires, réunions familiales et événements professionnels dans un lieu agréable.', 100.00),
('Hébergement (bungalows)', 'Prolongez votre séjour avec des bungalows pratiques pour profiter pleinement de la ferme.', 80.00)
ON DUPLICATE KEY UPDATE
    description = VALUES(description),
    price = VALUES(price);

INSERT INTO cash_register (reservation_id, amount, payment_method, received_by, status)
SELECT
    r.id,
    COALESCE(s.price, 0) * r.persons,
    'cash',
    'migration_step_5',
    'pending'
FROM reservations r
LEFT JOIN services s ON s.name = r.service
LEFT JOIN cash_register cr ON cr.reservation_id = r.id
WHERE cr.id IS NULL;

INSERT INTO users (name, phone, password, role) VALUES
('Administrateur Local', 'admin', '$2y$10$ZIUm4CNvlYBuvv1Z9w1SG.tA4t6d7YO.bLnG6ZcC7gX1sYT7rB2za', 'admin'),
('Caissier Local', 'cashier', '$2y$10$ZvDdQ2oP9d9dsiWonOPL/OKcDWAYqAbn1uthwx0vF1Ab/8oQFn46K', 'cashier'),
('Manager Local', 'manager', '$2y$10$qPmMAJGttUaaPGOKRRXb7uooRroqfJkDF3Xh8E9gSb6SZPA3uUwHq', 'manager')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password = VALUES(password),
    role = VALUES(role);

ALTER TABLE reservations
    ADD COLUMN IF NOT EXISTS option_name VARCHAR(160) NULL AFTER service;

ALTER TABLE reservations
    ADD COLUMN IF NOT EXISTS date_end DATE NULL AFTER date_visit;

ALTER TABLE reservations
    ADD COLUMN IF NOT EXISTS notes TEXT NULL AFTER persons;

ALTER TABLE reservations
    MODIFY status ENUM('pending', 'in_discussion', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending';

CREATE INDEX IF NOT EXISTS idx_reservations_service_option_date ON reservations(service, option_name, date_visit, status);
