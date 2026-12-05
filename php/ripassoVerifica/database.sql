-- Crea il database e selezionalo prima di creare la tabella.
CREATE DATABASE IF NOT EXISTS verifica_php CHARACTER SET utf8mb4;
USE verifica_php;

-- UNIQUE impedisce doppioni anche se arrivano due registrazioni insieme.
CREATE TABLE IF NOT EXISTS utenti (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);
