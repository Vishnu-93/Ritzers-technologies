CREATE DATABASE IF NOT EXISTS `ritzers` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ritzers`;

CREATE TABLE IF NOT EXISTS owner_users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    owner_slot TINYINT UNSIGNED NOT NULL DEFAULT 1 UNIQUE,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Private client-work notes are intentionally never queried by the public homepage.
CREATE TABLE IF NOT EXISTS private_client_work (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(160) NOT NULL,
    project_title VARCHAR(180) NOT NULL,
    service VARCHAR(120) NOT NULL,
    summary TEXT NOT NULL,
    private_notes TEXT NULL,
    completed_on DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_private_work_created (created_at)
) ENGINE=InnoDB;

-- Customer enquiries are private and visible only in the authenticated owner area.
CREATE TABLE IF NOT EXISTS contact_messages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    service VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    read_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_messages_created (created_at),
    INDEX idx_contact_messages_unread (read_at)
) ENGINE=InnoDB;
