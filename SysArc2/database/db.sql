-- ============================================================
--  SIMS — Sit In Monitoring System
--  Database: sims_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS sims_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sims_db;

-- ── STUDENTS TABLE ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS students (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  id_number     VARCHAR(50)  NOT NULL UNIQUE,
  last_name     VARCHAR(100) NOT NULL,
  first_name    VARCHAR(100) NOT NULL,
  middle_name   VARCHAR(100) DEFAULT '',
  year_level    TINYINT      NOT NULL,
  course        VARCHAR(50)  NOT NULL,
  address       TEXT         NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password      VARCHAR(255) NOT NULL,
  profile_pic   VARCHAR(255) DEFAULT '',
  remaining_session INT      DEFAULT 30,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── SIT-IN RECORDS TABLE ─────────────────────────────────
CREATE TABLE IF NOT EXISTS sitin_records (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT          NOT NULL,
  purpose     VARCHAR(100) NOT NULL,
  lab         VARCHAR(50)  NOT NULL,
  login_time  TIME         DEFAULT NULL,
  logout_time TIME         DEFAULT NULL,
  date        DATE         NOT NULL,
  status      ENUM('active','done') DEFAULT 'active',
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── RESERVATIONS TABLE ───────────────────────────────────
CREATE TABLE IF NOT EXISTS reservations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT          NOT NULL,
  purpose     VARCHAR(100) NOT NULL,
  lab         VARCHAR(50)  NOT NULL,
  time_in     TIME         NOT NULL,
  date        DATE         NOT NULL,
  status      ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── ANNOUNCEMENTS TABLE ──────────────────────────────────
CREATE TABLE IF NOT EXISTS announcements (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  message    TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── FEEDBACK TABLE ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS feedback (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT  NOT NULL,
  sitin_id    INT  DEFAULT NULL,
  rating      TINYINT NOT NULL,
  comments    TEXT DEFAULT '',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (sitin_id)   REFERENCES sitin_records(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── SEED: SAMPLE ANNOUNCEMENTS ───────────────────────────
INSERT INTO announcements (message, created_at) VALUES
  ('Welcome to the new SIMS portal! Please log in to check your sessions.', '2026-02-11 08:00:00'),
  ('Important Announcement: We are excited to announce the launch of our new website! Explore our latest products and services now!', '2024-05-08 10:00:00');
