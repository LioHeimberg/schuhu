-- SCHUHU Database Schema
-- Version: v0.3.0

DROP TABLE IF EXISTS `2facodes`;
DROP TABLE IF EXISTS `tokens`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `rate_limits`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50),
    email VARCHAR(255) NOT NULL UNIQUE,
    last_login DATETIME,
    last_logout DATETIME
);

CREATE TABLE IF NOT EXISTS `2facodes` (
    email VARCHAR(255),
    code VARCHAR(10),
    purpose VARCHAR(20) NOT NULL,
    validuntil DATETIME NOT NULL,
    PRIMARY KEY (email, code)
);

CREATE TABLE IF NOT EXISTS tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userid INT NOT NULL,
    token TEXT NOT NULL,
    FOREIGN KEY (userid) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS `sessions` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_used DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_token (`token`),
    INDEX idx_user (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limits (
    rate_key VARCHAR(191) PRIMARY KEY,
    attempts INT NOT NULL DEFAULT 0,
    window_started_at DATETIME NOT NULL
) ENGINE=InnoDB;