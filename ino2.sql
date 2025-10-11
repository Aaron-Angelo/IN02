-- schema.sql
CREATE DATABASE IF NOT EXISTS qf_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qf_portal;

-- Master “form” (logical document)
CREATE TABLE IF NOT EXISTS tos_forms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  form_code VARCHAR(20) NOT NULL DEFAULT 'QF-IN02',
  subject VARCHAR(120) NOT NULL,
  instructor VARCHAR(120) NOT NULL,
  semester VARCHAR(40) NOT NULL,
  school_year VARCHAR(25) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Immutable versions: each “edit” creates a new version_no
CREATE TABLE IF NOT EXISTS tos_versions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  form_id INT NOT NULL,
  version_no INT NOT NULL,
  note VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (form_id) REFERENCES tos_forms(id) ON DELETE CASCADE,
  UNIQUE KEY unique_version (form_id, version_no)
) ENGINE=InnoDB;

-- Row items (topics x Bloom levels)
CREATE TABLE IF NOT EXISTS tos_topics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  version_id INT NOT NULL,
  topic VARCHAR(255) NOT NULL,
  items_remember INT NOT NULL DEFAULT 0,
  items_understand INT NOT NULL DEFAULT 0,
  items_apply INT NOT NULL DEFAULT 0,
  items_analyze INT NOT NULL DEFAULT 0,
  items_evaluate INT NOT NULL DEFAULT 0,
  items_create INT NOT NULL DEFAULT 0,
  FOREIGN KEY (version_id) REFERENCES tos_versions(id) ON DELETE CASCADE
) ENGINE=InnoDB;
