CREATE TABLE JoueurCapaci (
    pseudo VARCHAR(50) PRIMARY KEY
);

CREATE TABLE PartieCapaci (
    id SERIAL PRIMARY KEY,
    joueur1 VARCHAR(50) REFERENCES JoueurCapaci(pseudo),
    joueur2 VARCHAR(50) REFERENCES JoueurCapaci(pseudo),
    joueurActuel VARCHAR(10), -- 'Bleu' ou 'Rouge'
    plateauJSON JSONB,        -- Stockage JSON pour le plateau
    etat VARCHAR(20) DEFAULT 'en_attente', -- 'en_attente', 'en_cours', 'terminee'
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);