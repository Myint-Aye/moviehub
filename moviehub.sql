-- =====================================================
-- MovieHub - tietokanta (3 taulua)
-- Tekijä: Myint, TiviJ25

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS moviehub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE moviehub;

DROP TABLE IF EXISTS movies;
DROP TABLE IF EXISTS genres;
DROP TABLE IF EXISTS users;

-- Genret
CREATE TABLE genres (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

-- Elokuvat (jokaisella elokuvalla yksi genre)
CREATE TABLE movies (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  genre_id    INT NOT NULL,
  title       VARCHAR(100) NOT NULL,
  year        INT,
  director    VARCHAR(100),
  rating      INT,               -- 1-5
  description TEXT,
  poster      VARCHAR(255),      -- kuvan tiedostonimi (images-kansiossa)
  FOREIGN KEY (genre_id) REFERENCES genres(id)
);

-- Admin-käyttäjät
CREATE TABLE users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL   -- salattu password_hash()-funktiolla
);

-- Esimerkkidata
INSERT INTO genres (name) VALUES
('Action'), ('Comedy'), ('Drama'), ('Science Fiction'), ('Animation');

INSERT INTO movies (genre_id, title, year, director, rating, description, poster) VALUES
(4, 'The Matrix',    1999, 'Lana ja Lilly Wachowski', 5, 'Tietokonehakkeri huomaa, että todellisuus ei ole sitä, miltä se näyttää.', NULL),
(4, 'Interstellar',  2014, 'Christopher Nolan',       5, 'Astronautit etsivät ihmiskunnalle uutta kotia avaruudesta.',              NULL),
(3, 'The Godfather', 1972, 'Francis Ford Coppola',    4, 'Mafiaperheen tarina, jossa nuorin poika joutuu perheen johtoon.',         NULL),
(5, 'Toy Story',     1995, 'John Lasseter',           4, 'Lelut heräävät eloon, kun ihmiset eivät katso.',                          NULL);

-- Admin-käyttäjä
-- Käyttäjätunnus: admin
-- Salasana:       admin123   (vaihda tämä oikeassa käytössä!)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$y2e1s1R/zsHdAMz2IMn/JOQTPrzQ88OzFYagbb6e6VF6Q92uNGQCe');
