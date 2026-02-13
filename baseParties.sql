DROP TABLE IF EXISTS PartieCapaci;
DROP TABLE IF EXISTS JoueurCapaci;

CREATE TABLE JoueurCapaci (
    id_Joueur INT SERIAL PRIMARY KEY,
    pseudo VARCHAR(50) UNIQUE NOT NULL
);



CREATE TABLE PartieCapaci (
    id_Partie INT SERIAL NOT NULL PRIMARY KEY,
    id_Createur INT NOT NULL,
    id_Adversaire INT DEFAULT NULL
    etat_Partie TEXT,
    est_Termine BOOLEAN NOT NULL,
    FOREIGN KEY (id_Createur) REFERENCES JoueurCapaci(id_Joueur),
    FOREIGN KEY (id_Adversaire) REFERENCES JoueurCapaci(id_Joueur)
);