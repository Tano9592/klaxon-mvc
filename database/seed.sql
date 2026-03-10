INSERT INTO agencies(name) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Bordeaux');

INSERT INTO users(firstname,lastname,email,phone,password,role)
VALUES
('Jean','Martin','user@test.com','0600000000','123456','user');

INSERT INTO users(firstname,lastname,email,phone,password,role)
VALUES
('Admin','Admin','admin@test.com','0600000000','123456','admin');

INSERT INTO trips
(departure_agency_id,arrival_agency_id,departure_datetime,arrival_datetime,total_places,available_places,user_id)
VALUES
(1,2,'2026-03-15 08:00','2026-03-15 12:00',3,3,1);