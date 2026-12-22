CREATE DATABASE CorsoFotografia;

USE CorsoFotografia;

CREATE TABLE Iscrizioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cognome VARCHAR(50) NOT NULL,
    nome VARCHAR(50) NOT NULL,
    codice_fiscale CHAR(16) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    data_iscrizione TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);