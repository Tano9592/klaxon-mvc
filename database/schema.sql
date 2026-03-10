CREATE DATABASE klaxon;

USE klaxon;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(50),
lastname VARCHAR(50),
email VARCHAR(100),
phone VARCHAR(20),
password VARCHAR(255),
role VARCHAR(20)
);

CREATE TABLE agencies(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100)
);

CREATE TABLE trips(
id INT AUTO_INCREMENT PRIMARY KEY,
departure_agency_id INT,
arrival_agency_id INT,
departure_datetime DATETIME,
arrival_datetime DATETIME,
total_places INT,
available_places INT,
user_id INT
);