
-- Create the Online Pharmacy database
CREATE DATABASE IF NOT EXISTS online_pharmacy;

-- Select the database
USE online_pharmacy;


-- Common table for all four user categories
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    user_code VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,

    role ENUM('Admin', 'Seller', 'Customer', 'Delivery Man')
        NOT NULL,

    status ENUM('Active', 'Inactive')
        NOT NULL DEFAULT 'Active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


-- Additional information for Admin users
CREATE TABLE IF NOT EXISTS admin_profiles (
    user_id INT PRIMARY KEY,
    position VARCHAR(100),
    experience VARCHAR(50),
    languages TEXT,
    security_question VARCHAR(255),
    security_answer_hash VARCHAR(255),
    emergency_contact_name VARCHAR(100),
    emergency_phone VARCHAR(20),
    photo VARCHAR(255),
    document VARCHAR(255),

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);
