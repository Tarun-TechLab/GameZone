-- GameZone database
-- Import this file in phpMyAdmin (Import tab). It creates the "gamezone_db"
-- database with 9 tables and fills in the games, ranks and achievements.
-- No user accounts are created: register on the website, then make your
-- own account the administrator (see README.md).

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS gamezone_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gamezone_db;

-- The three games (the admin can turn a game on or off)
CREATE TABLE games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(30) NOT NULL UNIQUE,                    -- also the name of the game's page, e.g. tic-tac-toe.php
    name VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Players and the administrator
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,                      -- password_hash() result, never the real password
    role ENUM('player', 'admin') NOT NULL DEFAULT 'player',
    status ENUM('active', 'blocked') NOT NULL DEFAULT 'active',
    bio VARCHAR(150) NULL,                               -- "About me" on the player's profile
    favourite_game_id INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_favourite_game FOREIGN KEY (favourite_game_id) REFERENCES games(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- One row for every finished game
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    level VARCHAR(10) NOT NULL,                          -- easy, medium or hard ("none" for Card Matching)
    result ENUM('win', 'loss') NOT NULL,
    score INT NOT NULL DEFAULT 0,
    played_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ranks, from a player's total points (games + daily bonus)
CREATE TABLE ranks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    min_score INT NOT NULL,
    color VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

-- Achievements of each game
-- type:  wins      = number of games won
--        games     = number of games played
--        score     = best score in one game
--        hard_wins = number of games won on Hard
CREATE TABLE achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(150) NOT NULL,
    icon VARCHAR(10) NOT NULL DEFAULT '🏆',
    type ENUM('wins', 'games', 'score', 'hard_wins') NOT NULL,
    target INT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Which player has unlocked which achievement
CREATE TABLE user_achievements (
    user_id INT NOT NULL,
    achievement_id INT NOT NULL,
    unlocked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, achievement_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- News posted by the admin, shown at the top of the dashboard
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    message VARCHAR(500) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,             -- 1 = shown on the dashboard, 0 = hidden
    created_by INT NULL,                                 -- the admin who posted it
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Who follows whom: follower_id follows following_id
CREATE TABLE follows (
    follower_id INT NOT NULL,
    following_id INT NOT NULL,
    followed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (follower_id, following_id),
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Daily bonus points: one row per player per day (the primary key stops a second claim)
CREATE TABLE daily_bonus (
    user_id INT NOT NULL,
    claimed_on DATE NOT NULL,
    points INT NOT NULL,
    PRIMARY KEY (user_id, claimed_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO games (id, slug, name, description) VALUES
(1, 'tic-tac-toe', 'Tic-Tac-Toe', 'Get three in a row against the computer. When the board is full, the oldest X and O disappear, so there is always a winner.'),
(2, 'number-guessing', 'Number Guessing', 'Find the secret number. After every guess you are told whether it is higher or lower.'),
(3, 'card-matching', 'Card Matching', 'Turn over two cards at a time and find all eight pairs in as few moves as you can.');

INSERT INTO ranks (name, min_score, color) VALUES
('Noob', 0, '#94a3b8'),
('Rookie', 300, '#22c55e'),
('Pro', 1000, '#38bdf8'),
('Master', 2500, '#a78bfa'),
('Legend', 5000, '#f59e0b');

INSERT INTO achievements (game_id, name, description, icon, type, target) VALUES
(1, 'First Win', 'Win your first game of Tic-Tac-Toe.', '🏆', 'wins', 1),
(1, 'Hard Winner', 'Beat the computer on Hard.', '🧠', 'hard_wins', 1),
(1, 'Five Wins', 'Win 5 games of Tic-Tac-Toe.', '🔥', 'wins', 5),
(1, 'Champion', 'Win 20 games of Tic-Tac-Toe.', '👑', 'wins', 20),
(2, 'Lucky Guess', 'Find the secret number for the first time.', '🎯', 'wins', 1),
(2, 'Sharp Guesser', 'Score 220 points or more in one game.', '⚡', 'score', 220),
(2, 'Hard Number', 'Win Number Guessing on Hard.', '💯', 'hard_wins', 1),
(2, 'Number Master', 'Find the secret number 10 times.', '🔢', 'wins', 10),
(3, 'First Match', 'Find all pairs for the first time.', '🃏', 'games', 1),
(3, 'Good Memory', 'Score 200 points or more in one game.', '✨', 'score', 200),
(3, 'Perfect Memory', 'Score 250 points or more in one game.', '💎', 'score', 250),
(3, 'Card Collector', 'Find all pairs in 10 games.', '🗂️', 'games', 10);
