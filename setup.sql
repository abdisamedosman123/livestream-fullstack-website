CREATE DATABASE IF NOT EXISTS streamly_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE streamly_db;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS channels (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category ENUM('Gaming','Sports','Music','Technology') NOT NULL,
  description TEXT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_channel_name (name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS follows (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  channel_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_follow (user_id, channel_id),
  CONSTRAINT fk_follows_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_follows_channel FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO channels (name, category, description, is_featured) VALUES
('Nova Gaming', 'Gaming', 'Gaming creator community and gameplay.', 1),
('Tech Vision', 'Technology', 'Technology, gadgets, and innovation.', 0),
('Music Lounge', 'Music', 'A space for music and listening communities.', 0),
('Football Zone', 'Sports', 'Football talk, match discussion, and sports community.', 0),
('Code Live', 'Technology', 'Programming sessions and developer learning.', 0),
('Game Central', 'Gaming', 'Gaming discoveries and community sessions.', 0);
