CREATE TABLE IF NOT EXISTS moto(
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS livreur(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL
);

CREATE TABLE If NOT EXISTS depot(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS zone(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS trajet(
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km NUMERIC(8,2) NOT NULL CHECK (distance_km > 0),
    UNIQUE(depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE affectation(
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE NOT NULL,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    UNIQUE (date_jour, moto_id),
    UNIQUE (date_jour, livreur_id),
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id)
);

CREATE TABLE tournee(
    id INT AUTO_INCREMENT PRIMARY KEY,
    affectation_id INT NOT NULL,
    trajet_id INT NOT NULL,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    recette NUMERIC(12, 2) NOT NULL CHECK (recette >= 0),
    carburant NUMERIC(12, 2) NOT NULL CHECK (carburant >= 0),
    CHECK (fin > debut),
    FOREIGN KEY (affectation_id) REFERENCES affectation(id) ON DELETE CASCADE,
    FOREIGN KEY (trajet_id) REFERENCES trajet(id)
);

CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(150),
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE versement_minimum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_effet DATE NOT NULL,
    montant NUMERIC(12,2) NOT NULL CHECK (montant >= 0),
    UNIQUE (moto_id, date_effet),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE taux_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_effet DATE NOT NULL UNIQUE,
    taux_haut NUMERIC(5,2) NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),
    taux_bas NUMERIC(5,2) NOT NULL CHECK (taux_bas BETWEEN 0 AND 100)
);