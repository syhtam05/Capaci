<?php
require_once 'Plateau/Plateau.php';
// --- CLASSE JEU ---

/**
 * Moteur du jeu Capachi gérant les tours et les conditions de victoire.
 */
class PartieCapaci {
    /** @var string */
    public string $joueur1;
    public string $joueur2;
    private string $joueurActuel;
    public string $etatPartie;
    /** @var Plateau */
    private Plateau $plateau;

    /**
     * Initialise une nouvelle partie.
     */
    public function __construct() {
        $this->plateau = new Plateau();
        $this->joueurActuel = "Blanc";
        $this->etatPartie = "debut";
    }

    /**
     * Place les pièces initiales.
     */
    public function initialiserPartie(): void {
        // Logique pour placer les 12 pièces de chaque joueur sur le plateau
        // (Exemple simplifié pour une pièce)
        $this->plateau->ajouterPiece(0, 0, new Papier("Blanc"));
        $this->plateau->ajouterPiece(0, 1, new Caillou("Blanc"));
        $this->plateau->ajouterPiece(0, 2, new Ciseau("Blanc"));
        $this->plateau->ajouterPiece(0, 3, new Caillou("Noir"));
        $this->plateau->ajouterPiece(0, 4, new Papier("Noir"));
        $this->plateau->ajouterPiece(0, 5, new Ciseau("Noir"));
        echo "Partie initialisée.\n";
    }

    /**
     * Alterne entre les joueurs Blanc et Noir.
     */
    public function changerJoueurActuel(): void {
        $this->joueurActuel = ($this->joueurActuel === "Blanc") ? "Noir" : "Blanc";
    }

    /**
     * Vérifie si une condition de fin de partie est remplie.
     * @return bool
     */
    public function verifierVictoire(): bool {
        $adversaire = ($this->joueurActuel === "Blanc") ? "Noir" : "Blanc";

        // Condition 1 : L'adversaire a perdu une famille complète
        if (!$this->plateau->familleRestante($adversaire)) {
            echo "Victoire ! L'adversaire a perdu une famille complète.\n";
            return true;
        }

        // Condition 2 : L'adversaire est bloqué
        if (!$this->plateau->peutEncoreJouer($adversaire)) {
            echo "Victoire ! L'adversaire est immobilisé.\n";
            return true;
        }

        return false;
    }

    public function getJoueurActuel(): string {
        return $this->joueurActuel;
    }
}
?>