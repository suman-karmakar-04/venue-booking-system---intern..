CREATE DATABASE venue_booking;

USE venue_booking;

CREATE TABLE venues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  description TEXT,
  image VARCHAR(255)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  venue_id INT,
  date DATE,
  time TIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (venue_id) REFERENCES venues(id)
);

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));

INSERT INTO venues (name, description, image) VALUES
('Grand Hall', 'Spacious AC hall with 500 capacity.', 'assets/venue1.jpg'),
('Banquet Palace', 'Ideal for weddings and receptions.', 'assets/venue2.jpg');
