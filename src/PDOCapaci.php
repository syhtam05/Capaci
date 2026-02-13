<?php
namespace App;

class PDOCapaci {
    private static $instance = null;
    private \PDO $db;
    
    private function __construct() {
        try {
            $host = 'localhost';
            $port = '5432';
            $dbname = 'mm234077';
            $user = 'mm234077';
            $pass = '20234077';

            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
            
            $this->db = new \PDO($dsn, $user, $pass, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die('Erreur de connexion PostgreSQL : ' . $e->getMessage());
        }
    }

    public static function getInstance(): PDOCapaci {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // --- GESTION DES JOUEURS ---

    public function getOrCreateJoueur(string $pseudo): void {
        $stmt = $this->db->prepare("
            INSERT INTO joueurcapaci (pseudo) 
            VALUES (?) 
            ON CONFLICT (pseudo) DO NOTHING
        ");
        $stmt->execute([$pseudo]);
    }

    public function insertPartie(PartieCapaci $partie): int {
        $jsonPartie = json_encode($partie);
        $stmt = $this->db->prepare("
            INSERT INTO PartieCapaci (joueur1, joueurActuel, plateauJSON, etat) 
            VALUES (?, ?, ?, 'en_attente')
        ");
        $stmt->execute([
            $partie->getPseudoActuel(), 
            $partie->getJoueurActuel(), 
            $jsonPartie
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function rejoindrePartie(int $idPartie, string $pseudoJ2): void {
        $stmt = $this->db->prepare("
            UPDATE PartieCapaci 
            SET joueur2 = ?, etat = 'en_cours' 
            WHERE id = ?
        ");
        $stmt->execute([$pseudoJ2, $idPartie]);
    }

    public function updatePartie(int $idPartie, PartieCapaci $partie): void {
        $jsonPartie = json_encode($partie);
        $etat = $partie->getEtatPartie() === 'Victoire' ? 'terminee' : 'en_cours';
        
        $stmt = $this->db->prepare("
            UPDATE PartieCapaci 
            SET plateauJSON = ?, joueurActuel = ?, etat = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $jsonPartie, 
            $partie->getJoueurActuel(), 
            $etat, 
            $idPartie
        ]);
    }

    public function getPartiesJoueur(string $pseudo): array {
        $stmt = $this->db->prepare("
            SELECT * FROM PartieCapaci 
            WHERE (joueur1 = ? OR joueur2 = ?) AND etat = 'en_cours'
        ");
        $stmt->execute([$pseudo, $pseudo]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPartiesEnAttente(string $pseudo): array {
        $stmt = $this->db->prepare("
            SELECT * FROM PartieCapaci 
            WHERE joueur1 != ? AND joueur2 IS NULL AND etat = 'en_attente'
        ");
        $stmt->execute([$pseudo]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupère la liste des parties terminées pour l'historique
     */
    public function getPartiesTerminees(): array {
        $stmt = $this->db->prepare("
            SELECT * FROM PartieCapaci 
            WHERE etat = 'terminee' 
            ORDER BY id DESC 
            LIMIT 20
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPartieById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM PartieCapaci WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }
}