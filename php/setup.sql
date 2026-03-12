-- ─────────────────────────────────────────────────────────────
--  setup.sql  –  Run this once to create the database & user
--  Usage:  mysql -u root -p < setup.sql
-- ─────────────────────────────────────────────────────────────

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS baseball_game
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE baseball_game;

-- 2. Players table  (one row per registered player)
CREATE TABLE IF NOT EXISTS players (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL UNIQUE,
    games_played INT DEFAULT 0,
    wins         INT DEFAULT 0,
    losses       INT DEFAULT 0,
    at_bats      INT DEFAULT 0,
    hits         INT DEFAULT 0,
    home_runs    INT DEFAULT 0,
    strikeouts   INT DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Game log  (one row per finished game)
CREATE TABLE IF NOT EXISTS game_log (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    player_name   VARCHAR(100) NOT NULL,
    result        ENUM('WIN','LOSS','TIE') NOT NULL,
    player_score  INT NOT NULL,
    cpu_score     INT NOT NULL,
    innings       INT NOT NULL,
    played_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Optional: create a dedicated app user
--    Replace 'YOUR_PASSWORD' with a real password before running!
-- CREATE USER IF NOT EXISTS 'baseball_user'@'localhost' IDENTIFIED BY 'YOUR_PASSWORD';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON baseball_game.* TO 'baseball_user'@'localhost';
-- FLUSH PRIVILEGES;
