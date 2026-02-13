<?php
class PDOCapaci {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $this->pdo = new PDO("pgsql:host=localhost;dbname=capaci;charset=utf8", "root", "");
    }

    public static function getInstance() {
        if (self::$instance == null) self::$instance = new PDOCapaci();
        return self::$instance;
    }

    public function getIdJoueur(string $pseudo): int {
        $req = $this->pdo->prepare("SELECT id_Joueur FROM JoueurCapaci WHERE pseudo = ?");
        $req->execute([$pseudo]);
        $res = $req->fetch();
        if ($res) return (int)$res['id_Joueur'];

        $ins = $this->pdo->prepare("INSERT INTO JoueurCapaci (pseudo) VALUES (?)");
        $ins->execute([$pseudo]);
        return (int)$this->pdo->lastInsertId();
    }

    public function lancerPartie(int $idCreateur, string $jsonPartie): int {
        $req = $this->pdo->prepare("INSERT INTO PartieCapaci (id_Createur, etat_Partie, est_Termine) VALUES (?, ?, 0)");
        $req->execute([$idCreateur, $jsonPartie]);
        return (int)$this->pdo->lastInsertId();
    }

    public function rejoindrePartie(int $idPartie, int $idAdversaire): void {
        $req = $this->pdo->prepare("UPDATE PartieCapaci SET id_Adversaire = ? WHERE id_Partie = ?");
        $req->execute([$idAdversaire, $idPartie]);
    }

    public function sauvegarderEtat(int $idPartie, string $jsonPartie, bool $fini): void {
        $valFini = $fini ? 1 : 0;
        $req = $this->pdo->prepare("UPDATE PartieCapaci SET etat_Partie = ?, est_Termine = ? WHERE id_Partie = ?");
        $req->execute([$jsonPartie, $valFini, $idPartie]);
    }
}