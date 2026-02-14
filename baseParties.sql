DROP TABLE PartieCapaci;
DROP TABLE JoueurCapaci;

CREATE TABLE JoueurCapaci (
    pseudo VARCHAR(50) PRIMARY KEY
);

CREATE TABLE PartieCapaci (
    id INT AUTO_INCREMENT PRIMARY KEY,
    joueur1 VARCHAR(50),
    joueur2 VARCHAR(50),
    joueurActuel ENUM('Bleu', 'Rouge'),
    plateauJSON JSON,
    etat ENUM('en_attente', 'en_cours', 'terminee') DEFAULT 'en_attente',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_joueur1 FOREIGN KEY (joueur1) REFERENCES JoueurCapaci(pseudo),
    CONSTRAINT fk_joueur2 FOREIGN KEY (joueur2) REFERENCES JoueurCapaci(pseudo)
);