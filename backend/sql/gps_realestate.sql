-- ===============================
-- Database: gps_realestate
-- ===============================
-- ===============================
-- CREATE DATABASE IF NOT EXISTS gps_realestate;
-- ===============================
USE if0_41079377_realestate;

-- ===============================
-- Table: leads
-- ===============================

CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    property VARCHAR(150),
    source VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ===============================
-- Table: properties
-- ===============================
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    image VARCHAR(255) NOT NULL,
    price VARCHAR(50) NOT NULL,
    location VARCHAR(150),
    area VARCHAR(50),
    bedrooms INT,
    bathrooms INT,
    description TEXT,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
