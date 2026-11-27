-- ============================================================
-- FITNESS PRO — Database Schema
-- Run this to create/recreate the database tables
-- ============================================================

CREATE DATABASE IF NOT EXISTS fitness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitness;

-- USERS
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100)  NOT NULL,
    email    VARCHAR(150)  NOT NULL UNIQUE,
    password VARCHAR(255)  NOT NULL   -- bcrypt hash via password_hash()
);

-- WORKOUTS
CREATE TABLE IF NOT EXISTS workouts (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT          NOT NULL,
    workout  VARCHAR(150) NOT NULL,
    duration INT          NOT NULL DEFAULT 0,   -- minutes
    calories INT          NOT NULL DEFAULT 0,
    date     DATE         NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- WATER TRACKER
-- One row per user per day (UPSERT logic in water.php keeps it clean)
CREATE TABLE IF NOT EXISTS water_tracker (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT  NOT NULL,
    glasses INT  NOT NULL DEFAULT 0,
    date    DATE NOT NULL,
    UNIQUE KEY unique_user_day (user_id, date),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- CALORIE CALCULATOR LOG
CREATE TABLE IF NOT EXISTS calories (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT            NOT NULL,
    activity VARCHAR(100)   NOT NULL,
    km       DECIMAL(6,2)   NOT NULL DEFAULT 0,
    calories INT            NOT NULL DEFAULT 0,
    date     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- DIET PLANS
-- One row per user per day (UPSERT logic in diet.php prevents duplicates)
CREATE TABLE IF NOT EXISTS diet (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id   INT          NOT NULL,            -- FIX: added user_id column
    day       VARCHAR(20)  NOT NULL,
    breakfast VARCHAR(255) NOT NULL,
    lunch     VARCHAR(255) NOT NULL,
    dinner    VARCHAR(255) NOT NULL,
    UNIQUE KEY unique_user_day (user_id, day),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
