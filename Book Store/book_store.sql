CREATE DATABASE book_store;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    price DECIMAL(10,2),
    category VARCHAR(50)
);

INSERT INTO books (title, author, price, category)
VALUES ('Sample Book', 'John Doe', 299.99, 'Science');

SELECT * FROM books;
