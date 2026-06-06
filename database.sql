-- Wedding Photo Gallery Database Schema
-- Run this SQL in phpMyAdmin or MySQL CLI

  


CREATE TABLE IF NOT EXISTS photos (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  filename   VARCHAR(255)     NOT NULL,
  filepath   VARCHAR(500)     NOT NULL,
  filesize   INT UNSIGNED     DEFAULT 0,
  uploaded_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_uploaded_at (uploaded_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
