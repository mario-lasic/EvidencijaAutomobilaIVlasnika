CREATE DATABASE IF NOT EXISTS baza_automobila
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'auto_user'@'localhost'
    IDENTIFIED BY '123456';

GRANT ALL PRIVILEGES ON baza_automobila.* TO 'auto_user'@'localhost';

FLUSH PRIVILEGES;

USE baza_automobila;

CREATE TABLE IF NOT EXISTS vlasnici
(
    id      INT PRIMARY KEY AUTO_INCREMENT,
    ime     VARCHAR(50)  NOT NULL,
    prezime VARCHAR(50)  NOT NULL,
    email   VARCHAR(100) NOT NULL,
    aktivan TINYINT(1)   NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS automobili
(
    id        INT PRIMARY KEY AUTO_INCREMENT,
    naziv     VARCHAR(100)   NOT NULL,
    godina    INT            NOT NULL,
    cijena    DECIMAL(10, 2) NOT NULL,
    slika     VARCHAR(255)   NULL,
    vrsta     VARCHAR(50)    NOT NULL DEFAULT 'Limuzina',
    vlasnikid INT            NOT NULL,

    CONSTRAINT fk_automobili_vlasnici
        FOREIGN KEY (vlasnikid)
            REFERENCES vlasnici (id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
);