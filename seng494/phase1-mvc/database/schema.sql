-- Clinic Booking — Phase 1 schema (MySQL 8 / MariaDB 10.4+)
-- Resources: doctors (second resource) and appointments (main resource).
-- appointments.doctor_id is a foreign key to doctors.id.

DROP DATABASE IF EXISTS clinic_booking;
CREATE DATABASE clinic_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinic_booking;

-- Users who can log in (staff). Passwords are stored with password_hash().
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctors (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    specialty  VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    phone      VARCHAR(20)  NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE appointments (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    doctor_id        INT UNSIGNED NOT NULL,
    patient_name     VARCHAR(100) NOT NULL,
    patient_phone    VARCHAR(20)  NOT NULL,
    appointment_date DATE         NOT NULL,
    appointment_time TIME         NOT NULL,
    reason           VARCHAR(255) NULL,
    status           ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    -- A doctor cannot have two appointments in the same slot.
    CONSTRAINT uq_doctor_slot UNIQUE (doctor_id, appointment_date, appointment_time)
) ENGINE=InnoDB;

-- Demo data -----------------------------------------------------------------
-- Demo login: admin@clinic.test / password   (change it after the first login)
INSERT INTO users (name, email, password_hash) VALUES
('Clinic Admin', 'admin@clinic.test', '$2y$10$8sRdo9DtcW61WFmT3giEae3MSlLOGo0ZPt4eCMZVSxM7RHooUxXWa');

INSERT INTO doctors (name, specialty, email, phone) VALUES
('Dr. Sara Al-Harbi',   'General Practice', 'sara@clinic.test',   '0500000001'),
('Dr. Omar Al-Qahtani', 'Pediatrics',       'omar@clinic.test',   '0500000002'),
('Dr. Lina Al-Otaibi',  'Dermatology',      'lina@clinic.test',   '0500000003');

INSERT INTO appointments (doctor_id, patient_name, patient_phone, appointment_date, appointment_time, reason) VALUES
(1, 'Ahmed Saleh',  '0551111111', CURDATE() + INTERVAL 1 DAY, '09:00:00', 'Annual check-up'),
(2, 'Noura Fahad',  '0552222222', CURDATE() + INTERVAL 2 DAY, '10:30:00', 'Child vaccination'),
(3, 'Khalid Nasser','0553333333', CURDATE() + INTERVAL 3 DAY, '13:00:00', 'Skin rash');
