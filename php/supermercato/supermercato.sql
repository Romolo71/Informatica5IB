-- Creo il database, se non esiste già.
CREATE DATABASE IF NOT EXISTS Supermercato CHARACTER SET utf8mb4;

-- Dico che voglio usare questo database.
USE Supermercato;

-- Creo la tabella Utenti, se non esiste già.
CREATE TABLE IF NOT EXISTS Utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- numero che identifica ogni utente
    cognome VARCHAR(50) NOT NULL,
    nome VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,      -- la tengo lunga perché salvo la password cifrata
    UNIQUE (cognome, nome)               -- non voglio due utenti con stesso cognome e nome
);

-- Creo la tabella Articoli. Dopo l'ultima colonna non metto la virgola.
CREATE TABLE IF NOT EXISTS Articoli (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- numero che identifica ogni riga
    idArticolo VARCHAR(100) NOT NULL,    -- codice dell'articolo, per esempio A001
    descrizione TEXT,
    marca VARCHAR(50),
    categoria VARCHAR(50),
    prezzo DECIMAL(10, 2) NOT NULL
);

-- Creo la tabella Sconti. La collego ad Articoli usando idArticolo.
CREATE TABLE IF NOT EXISTS Sconti (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- numero che identifica ogni sconto
    idArticolo VARCHAR(100) NOT NULL,    -- lo stesso codice che uso in Articoli
    sconto DECIMAL(5, 2) NOT NULL        -- percentuale, per esempio 20 vuol dire 20%
);

-- Inserisco qualche articolo di prova (marche inventate).
INSERT INTO Articoli (idArticolo, descrizione, marca, categoria, prezzo) VALUES
('A001', 'Pasta 500 g', 'Grano Bello', 'Alimentari', 1.20),
('A002', 'Latte 1 l', 'Valle Verde', 'Latticini', 1.60),
('A003', 'Biscotti 400 g', 'Dolce Forno', 'Colazione', 2.80),
('A004', 'Detersivo piatti', 'Pulito Più', 'Casa', 2.50),
('A005', 'Caffè 250 g', 'Aroma Nero', 'Colazione', 4.00);

-- Metto in sconto solo alcuni articoli: A002 e A004 non devono comparire nella pagina.
INSERT INTO Sconti (idArticolo, sconto) VALUES
('A001', 10),
('A003', 25),
('A005', 20);