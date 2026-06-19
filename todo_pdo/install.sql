-- install.sql — Création DB + tables pour To-Do List Pro

CREATE DATABASE IF NOT EXISTS todo_pdo_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE todo_pdo_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table stagiaires (remplace le système de tâches)
CREATE TABLE IF NOT EXISTS trainees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  promo VARCHAR(20) NOT NULL,
  filiere VARCHAR(100) NOT NULL,
  numero_cin VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trainees_users
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,
  CONSTRAINT uq_trainees_numero_cin UNIQUE (numero_cin)
) ENGINE=InnoDB;


