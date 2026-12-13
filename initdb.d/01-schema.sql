-- SCHUHU Database Schema
-- Version: v0.0.1

DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `2facodes`;
DROP TABLE IF EXISTS `tokens`;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL,
    role VARCHAR(50),
    email VARCHAR(255) NOT NULL UNIQUE,
    last_login DATETIME,
    last_logout DATETIME
);

CREATE TABLE IF NOT EXISTS 2facodes (
    user VARCHAR(255),
    domain VARCHAR(255),
    code VARCHAR(10),
    validuntil DATETIME NOT NULL,
    PRIMARY KEY (user, domain, code)
);

CREATE TABLE IF NOT EXISTS tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userid INT NOT NULL,
    token TEXT NOT NULL,
    FOREIGN KEY (userid) REFERENCES users(id)
);