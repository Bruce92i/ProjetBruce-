DROP DATABASE IF NOT EXISTS brucepower;
CREATE DATABASE brucepower;
USE brucepower;


CREATE TABLE Utilisateurs (
   id_user INT PRIMARY KEY AUTO_INCREMENT,
   nom_utilisateur VARCHAR(50),
   email VARCHAR(100),
   rôle VARCHAR(50),
   password VARCHAR(255)
);


CREATE TABLE Marchandises (
   id_march INT PRIMARY KEY AUTO_INCREMENT,
   nom VARCHAR(100),
   description TEXT,
   pointure VARCHAR(20),             
   pu DECIMAL(10,2),                
   qte INT,                         
   id_user INT NOT NULL,
   etat ENUM('active','desactive') DEFAULT 'active',
   FOREIGN KEY (id_user) REFERENCES Utilisateurs(id_user)
);


CREATE TABLE Images (
   id_image INT PRIMARY KEY AUTO_INCREMENT,
    couleur VARCHAR(50),
   url VARCHAR(255),
   id_march INT NOT NULL,
   FOREIGN KEY (id_march) REFERENCES Marchandises(id_march)
);



CREATE TABLE Commandes (
   id_com INT PRIMARY KEY AUTO_INCREMENT,
   nom_client VARCHAR(100),
   telephone VARCHAR(20),
   email VARCHAR(100),
   adresse TEXT,
   date_commande DATETIME,
   id_user INT NOT NULL,
   FOREIGN KEY (id_user) REFERENCES Utilisateurs(id_user)
);


CREATE TABLE Paiements (
   id_pay INT PRIMARY KEY AUTO_INCREMENT,
   libelle VARCHAR(100),
   date_paiement DATE,
   montant DECIMAL(10,2),
   id_com INT NOT NULL,
   FOREIGN KEY (id_com) REFERENCES Commandes(id_com)
);


CREATE TABLE Details_commandes (
   id INT PRIMARY KEY AUTO_INCREMENT,
   quantite INT,
   prix_unitaire DECIMAL(10,2),       
   id_march INT NOT NULL,
   id_com INT NOT NULL,
   FOREIGN KEY (id_march) REFERENCES Marchandises(id_march),
   FOREIGN KEY (id_com) REFERENCES Commandes(id_com)
);
INSERT INTO Utilisateurs(nom_utilisateur, email, rôle, password) VALUES 
('user1', 'user1@gmail.com', 'admin', '$2a$12$QG6Eu7Ls7Qx3NckxIEsFBODQ9vswB5G/I9Ie1HZRUK/.ZoP1QS0rK');//pass1
INSERT INTO Marchandises(nom, description, pointure, pu, qte, id_user) VALUES
('Air Force', 'Cette paire est révolutionnaire, elle transcende le temps et la nature, et vous offre un confort remarquable, vous amenant dans une autre dimension.', '42,43,44', 35, 100, 1),
('Air Jordan', 'Cette paire est révolutionnaire, elle transcende le temps et la nature, et vous offre un confort remarquable, vous amenant dans une autre dimension.',  '42,43,44', 35, 100, 1),
('Blazer', 'Cette paire est révolutionnaire, elle transcende le temps et la nature, et vous offre un confort remarquable, vous amenant dans une autre dimension.', '42,43,44', 30, 100, 1),
('Crater', 'Cette paire est révolutionnaire, elle transcende le temps et la nature, et vous offre un confort remarquable, vous amenant dans une autre dimension.', '42,43,44', 30, 100, 1),
('Hippie', 'Cette paire est révolutionnaire, elle transcende le temps et la nature, et vous offre un confort remarquable, vous amenant dans une autre dimension.', '42,43,44', 25, 100, 1);
INSERT INTO Images(url, couleur, id_march) VALUES
('./img/01.png', 'green', 1),
('./img/Air force2.png', 'cornflowerblue', 1),
('./img/jorda 1.png', 'red', 2),
('./img/Jordan2.jpg', 'black', 2),
('./img/blazer.png', '#E9E3E3', 3),
('./img/blazer2.png', 'white', 3),
('./img/crater.png', 'white', 4),
('./img/crater2.png', 'cornflowerblue', 4),
('./img/hippie.png', 'gray', 5),
('./img/HIPPIE 2.png', 'brown', 5);
INSERT INTO Commandes(nom_client, telephone, email, adresse, date_commande, id_user) VALUES
('Martin', '099000001', 'martin@gmail.com', 'Adresse 1', NOW(), 1),
('Philippien', '099000002', 'philippien@gmail.com', 'Adresse 2', NOW(), 1),
('Hercule', '099000003', 'hercule@gmail.com', 'Adresse 3', NOW(), 1),
('Marcus', '099000004', 'marcus@gmail.com', 'Adresse 4', NOW(), 1),
('Heracles', '099000005', 'heraclus@gmail.com', 'Adresse 5', NOW(), 1),
('Bouda', '099000006', 'bouda@gmail.com', 'Adresse 6', NOW(), 1),
('Zeus', '099000007', 'zeus@gmail.com', 'Adresse 7', NOW(), 1),
('Zero', '099000008', 'zeo@gmail.com', 'Adresse 8', NOW(), 1),
('Subzero', '099000009', 'subzero@gmail.com', 'Adresse 9', NOW(), 1),
('Scorpion', '0990000010', 'scorpion@gmail.com', 'Adresse 10', NOW(), 1);
INSERT INTO Paiements(libelle, date_paiement, montant, id_com) VALUES
('Paiement 1', CURDATE(), 21, 1),
('Paiement 2', CURDATE(), 22, 2),
('Paiement 3', CURDATE(), 23, 3),
('Paiement 4', CURDATE(), 24, 4),
('Paiement 5', CURDATE(), 25, 5),
('Paiement 6', CURDATE(), 26, 6),
('Paiement 7', CURDATE(), 27, 7),
('Paiement 8', CURDATE(), 28, 8),
('Paiement 9', CURDATE(), 29, 9),
('Paiement 10', CURDATE(), 30, 10);
INSERT INTO Details_commandes(quantite, prix_unitaire, id_march, id_com) VALUES
(1, 35, 1, 1),
(2, 35, 2, 2),
(3, 30, 3, 3),
(4, 30, 4, 4),
(5, 25, 5, 5),
(6, 35, 1, 6),
(7, 35, 2, 7),
(8, 30, 3, 8),
(9, 30, 4, 9),
(10, 25, 5, 10);



