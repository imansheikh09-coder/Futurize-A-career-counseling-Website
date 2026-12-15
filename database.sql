-- Futurize database setup
-- Import this file in phpMyAdmin (Import tab), or run it in the MySQL console.

CREATE DATABASE IF NOT EXISTS futurize_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE futurize_db;

CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(100) NOT NULL,          -- "First Last", shown on the dashboard
  email      VARCHAR(255) NOT NULL UNIQUE,   -- used to log in
  password   VARCHAR(255) NOT NULL,          -- bcrypt hash from password_hash()
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
