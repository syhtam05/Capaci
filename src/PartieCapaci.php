<?php
namespace App;

use App\Plateau\Plateau;
use App\Piece\Feuille;
use App\Piece\Caillou;
use App\Piece\Ciseau;

/**
 * Moteur du jeu Capachi gérant les tours et les conditions de victoire.
 */
class PartieCapaci implements \JsonSerializable {
    /** @var string */
    public string $joueur1;
    public string $joueur2;
    private string $joueurActuel;
    private string $pseudoActuel;
    public string $etatPartie;
    /** @var Plateau */
    private Plateau $plateau;

    /**
     * Initialise une nouvelle partie.
     */
    public function __construct() {
        $this->plateau = new Plateau();
        $this->joueurActuel = "Bleu";
        $this->pseudoActuel = "";
        $this->etatPartie = "Login";
    }

    public function setEtatPartie(string $nouvelEtat): void {
        $this->etatPartie = $nouvelEtat;
    }

    public function getEtatPartie(): string {
        return $this->etatPartie;
    }

    /**
     * Place les pièces initiales.
     */
    public function initialiserPartie(): void {
        // --- JOUEUR BLEU (Lignes 0 et 1) ---
        // Ligne 0
        $this->plateau->ajouterPiece(0, 0, new Feuille("Bleu"));
        $this->plateau->ajouterPiece(1, 0, new Ciseau("Bleu"));
        $this->plateau->ajouterPiece(2, 0, new Caillou("Bleu"));
        $this->plateau->ajouterPiece(3, 0, new Caillou("Bleu"));
        $this->plateau->ajouterPiece(4, 0, new Ciseau("Bleu"));
        $this->plateau->ajouterPiece(5, 0, new Feuille("Bleu"));
        
        // Ligne 1
        $this->plateau->ajouterPiece(0, 1, new Ciseau("Bleu"));
        $this->plateau->ajouterPiece(1, 1, new Caillou("Bleu"));
        $this->plateau->ajouterPiece(2, 1, new Feuille("Bleu"));
        $this->plateau->ajouterPiece(3, 1, new Feuille("Bleu"));
        $this->plateau->ajouterPiece(4, 1, new Caillou("Bleu"));
        $this->plateau->ajouterPiece(5, 1, new Ciseau("Bleu"));


        // --- JOUEUR ROUGE (Lignes 4 et 5) ---
        // Ligne 4
        $this->plateau->ajouterPiece(0, 4, new Ciseau("Rouge"));
        $this->plateau->ajouterPiece(1, 4, new Caillou("Rouge"));
        $this->plateau->ajouterPiece(2, 4, new Feuille("Rouge"));
        $this->plateau->ajouterPiece(3, 4, new Feuille("Rouge"));
        $this->plateau->ajouterPiece(4, 4, new Caillou("Rouge"));
        $this->plateau->ajouterPiece(5, 4, new Ciseau("Rouge"));

        // Ligne 5
        $this->plateau->ajouterPiece(0, 5, new Feuille("Rouge"));
        $this->plateau->ajouterPiece(1, 5, new Ciseau("Rouge"));
        $this->plateau->ajouterPiece(2, 5, new Caillou("Rouge"));
        $this->plateau->ajouterPiece(3, 5, new Caillou("Rouge"));
        $this->plateau->ajouterPiece(4, 5, new Ciseau("Rouge"));
        $this->plateau->ajouterPiece(5, 5, new Feuille("Rouge"));
    }

    public function getPlateau(): Plateau {
        return $this->plateau;
    }

    /**
     * Alterne entre les joueurs Bleu et Rouge.
     */
    public function changerJoueurActuel(): void {
        $this->joueurActuel = ($this->joueurActuel === "Bleu") ? "Rouge" : "Bleu";
    }

    /**
     * Vérifie si une condition de fin de partie est remplie.
     * @return bool
     */
    public function verifierVictoire(): bool {
        $adversaire = ($this->joueurActuel === "Bleu") ? "Rouge" : "Bleu";

        if (!$this->plateau->familleRestante($adversaire)) {
            return true;
        }

        if (!$this->plateau->peutEncoreJouer($adversaire)) {
            return true;
        }

        return false;
    }

    public function getJoueurActuel(): string {
        return $this->joueurActuel;
    }

    public function setPseudoActuel(?string $pseudo): void {
        $this->pseudoActuel = $pseudo ?? ""; 
    }

    public function getPseudoActuel(): string {
        return $this->pseudoActuel;
    }

    public function jsonSerialize(): mixed {
        return [
            'etatPartie'   => $this->etatPartie,
            'joueurActuel' => $this->joueurActuel,
            'plateau'      => $this->plateau
        ];
    }

    public function chargerDepuisTableau(array $data): void {
        if ($data === null) return;
        
        $this->etatPartie = $data['etatPartie'] ?? 'Login';
        $this->joueurActuel = $data['joueurActuel'] ?? "Bleu";

        // IMPORTANT : On vide le plateau avant de reconstruire
        $this->plateau = new \App\Plateau\Plateau(); 

        if (isset($data['plateau']['grille'])) {
            foreach ($data['plateau']['grille'] as $x => $colonne) {
                foreach ($colonne as $y => $infosPiece) {
                    if (isset($infosPiece['type'])) {
                        // Vérifie que le nom de la classe est BIEN formé
                        // Si tes classes sont dans App\Piece, il faut le préfixe
                        $typeCourt = ucfirst(strtolower($infosPiece['type'])); // feuille -> Feuille
                        $classeNom = "App\\Piece\\" . $typeCourt;
                        
                        if (class_exists($classeNom)) {
                            $piece = new $classeNom($infosPiece['couleur']);
                            $this->plateau->ajouterPiece((int)$x, (int)$y, $piece);
                        }
                    }
                }
            }
        }
    }
}
?>