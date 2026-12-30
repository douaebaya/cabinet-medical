-- Créez d'abord la base "cabinet_medical", puis importez ce fichier dedans.
CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
);
CREATE TABLE patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  maladie VARCHAR(150) NOT NULL
);
CREATE TABLE medicaments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  posologie VARCHAR(150) NOT NULL
);
CREATE TABLE rendezvous (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  date_heure DATETIME NOT NULL,
  FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);
CREATE TABLE ordonnances (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  medicament_id INT NOT NULL,
  instructions VARCHAR(255) NOT NULL,
  date_ordonnance DATE NOT NULL,
  FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
  FOREIGN KEY (medicament_id) REFERENCES medicaments(id) ON DELETE CASCADE
);
CREATE TABLE paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  montant DECIMAL(10,2) NOT NULL,
  date_paiement DATE NOT NULL,
  statut VARCHAR(20) NOT NULL,
  FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);
-- Compte de démonstration : admin / Demo2026!
INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe) VALUES ('admin', '$2y$10$J6UlkJxKeGO/lCKjn3HyH.PZ11Do5psNJZANccPEat/gC2d7wB256');
-- Données fictives
INSERT INTO patients (nom, age, maladie) VALUES ('Patient Exemple 1', 34, 'Grippe'), ('Patient Exemple 2', 52, 'Hypertension');
INSERT INTO medicaments (nom, posologie) VALUES ('Paracétamol', 'Selon ordonnance');
INSERT INTO rendezvous (patient_id, date_heure) VALUES (1, '2027-01-05 09:00:00');
