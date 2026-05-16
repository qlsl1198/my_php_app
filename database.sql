-- MySQL에서 실행: CREATE DATABASE 및 사용자 테이블
-- mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS epitec_auth
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE epitec_auth;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
