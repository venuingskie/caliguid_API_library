CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE IF NOT EXISTS books (
    id         INT(11)      NOT NULL AUTO_INCREMENT,
    title      VARCHAR(150) NOT NULL,
    author     VARCHAR(100) NOT NULL,
    genre      VARCHAR(50)  NOT NULL,
    year       YEAR         NOT NULL,
    status     VARCHAR(20)  NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO books (title, author, genre, year, status) VALUES
('Noli Me Tangere',         'Jose Rizal',         'Fiction',      1887, 'Available'),
('El Filibusterismo',       'Jose Rizal',         'Fiction',      1891, 'Borrowed'),
('The Great Gatsby',        'F. Scott Fitzgerald', 'Classic',      1925, 'Available'),
('To Kill a Mockingbird',   'Harper Lee',          'Drama',        1960, 'Available'),
('Harry Potter',            'J.K. Rowling',        'Fantasy',      1997, 'Borrowed'),
('The Alchemist',           'Paulo Coelho',        'Inspirational',1988, 'Available');
