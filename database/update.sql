-- Brings a GameZone database made by an older version up to date.
-- It only ADDS what is missing (announcements, About me, follows, daily bonus).
-- Your accounts, scores and achievements stay as they are, and it is safe to run more than once.
-- phpMyAdmin: Import tab > choose this file > Import.

SET NAMES utf8mb4;
USE gamezone_db;

-- News posted by the admin, shown at the top of the dashboard
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    message VARCHAR(500) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- "About me" and favourite game
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS bio VARCHAR(150) NULL AFTER status,
    ADD COLUMN IF NOT EXISTS favourite_game_id INT NULL AFTER bio,
    ADD CONSTRAINT fk_favourite_game FOREIGN KEY IF NOT EXISTS (favourite_game_id) REFERENCES games(id) ON DELETE SET NULL;

-- Who follows whom
CREATE TABLE IF NOT EXISTS follows (
    follower_id INT NOT NULL,
    following_id INT NOT NULL,
    followed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (follower_id, following_id),
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Daily bonus points
CREATE TABLE IF NOT EXISTS daily_bonus (
    user_id INT NOT NULL,
    claimed_on DATE NOT NULL,
    points INT NOT NULL,
    PRIMARY KEY (user_id, claimed_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
