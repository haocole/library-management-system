CREATE DATABASE IF NOT EXISTS library_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

CREATE TABLE users (
  user_id   INT AUTO_INCREMENT PRIMARY KEY,
  role      ENUM('MEMBER','STAFF','ADMIN') NOT NULL DEFAULT 'MEMBER',
  full_name VARCHAR(100) NOT NULL,
  email     VARCHAR(100) NOT NULL UNIQUE,
  phone     VARCHAR(20),
  address   VARCHAR(255),
  password  VARCHAR(255) NOT NULL,
  status    ENUM('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
);

CREATE TABLE categories (
  category_id   INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE books (
  book_id      INT AUTO_INCREMENT PRIMARY KEY,
  category_id  INT NOT NULL,
  title        VARCHAR(200) NOT NULL,
  author       VARCHAR(100) NOT NULL,
  publisher    VARCHAR(100),
  publish_year INT,
  isbn         VARCHAR(20) UNIQUE,
  description  TEXT,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE book_copies (
  copy_id  INT AUTO_INCREMENT PRIMARY KEY,
  book_id  INT NOT NULL,
  barcode  VARCHAR(50) NOT NULL UNIQUE,
  status   ENUM('AVAILABLE','BORROWED','DAMAGED','LOST') NOT NULL DEFAULT 'AVAILABLE',
  FOREIGN KEY (book_id) REFERENCES books(book_id)
);

CREATE TABLE loans (
  loan_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  copy_id     INT NOT NULL,
  borrow_date DATE NOT NULL,
  due_date    DATE NOT NULL,
  return_date DATE NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (copy_id) REFERENCES book_copies(copy_id)
);
INSERT INTO users (role, full_name, email, password) VALUES
  ('ADMIN', 'Quan tri vien', 'admin@library.local', '$2y$10$MyOXnVi0ass3nQWBixsF7u1lNjLYKddZoqeKN1SbUzkL2MM.nx4ey'),
  ('STAFF', 'Nhan vien',     'staff@library.local', '$2y$10$MyOXnVi0ass3nQWBixsF7u1lNjLYKddZoqeKN1SbUzkL2MM.nx4ey');