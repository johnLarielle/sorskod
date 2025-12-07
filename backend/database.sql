CREATE DATABASE IF NOT EXISTS lib;
USE lib;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(50),
    published_year INT,
    genre VARCHAR(100),
    description TEXT,
    cover_image VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, isbn, published_year, genre, description) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', '978-0743273565', 1925, 'Fiction', 'A classic novel about the American Dream.'),
('1984', 'George Orwell', '978-0451524935', 1949, 'Science Fiction', 'A dystopian novel about totalitarianism.'),
('To Kill a Mockingbird', 'Harper Lee', '978-0061120084', 1960, 'Fiction', 'A story of racial injustice and childhood innocence.');

