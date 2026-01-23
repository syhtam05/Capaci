<?php

// --- CLASSES DE PIÈCES ---

/**
 * Classe de base représentant une pièce du jeu Capachi.
 */
abstract class Piece {
    /** @var string "Noir" ou "Blanc" */
    protected string $couleur; // "Noir" ou "Blanc"

    /**
     * Méthode abstraite pour définir qui bat qui
     */
    abstract public function peutCapturer(Piece $cible): bool;

    public function getCouleur(): string {
        return $this->couleur;
    }
}

/**
 * Spécialisation pour la famille Caillou.
 */
class Caillou extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Ciseau;
    }
}

/**
 * Spécialisation pour la famille Papier.
 */
class Papier extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Caillou;
    }
}

/**
 * Spécialisation pour la famille Ciseau.
 */
class Ciseau extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Papier;
    }
}

// --- CLASSE PLATEAU ---

/**
 * Gère la logique de la grille de jeu et les règles de mouvement.
 */
class Plateau {
    /** @var array Grille 2D de 6x6 */
    private array $grille; // Tableau 2D [6][6]

    /**
     * Initialise le plateau vide.
     */
    public function __construct() {
        $this->grille = array_fill(0, 6, array_fill(0, 6, null));
    }

    /**
     * Ajoute une pièce sur le plateau à des coordonnées précises.
     * * @param int $x Colonne (0-5)
     * @param int $y Ligne (0-5)
     * @param Piece $piece L'objet pièce à placer
     * @throws Exception Si les coordonnées sont hors limites ou la case occupée
     */
    public function ajouterPiece(int $x, int $y, Piece $piece): void {
        // 1. Vérification des limites du plateau (6x6)
        if ($x < 0 || $x >= 6 || $y < 0 || $y >= 6) {
            throw new Exception("Coordonnées ($x, $y) hors limites du plateau.");
        }

        // 2. Vérification si la case est déjà prise (optionnel mais conseillé)
        if ($this->grille[$x][$y] !== null) {
            throw new Exception("La case ($x, $y) est déjà occupée.");
        }

        // 3. Placement de la pièce
        $this->grille[$x][$y] = $piece;
    }

    /**
     * @param int $x
     * @param int $y
     * @return Piece|null
     */
    public function getPieceA(int $x, int $y): ?Piece {
        if ($x < 0 || $x > 5 || $y < 0 || $y > 5) return null;
        return $this->grille[$x][$y];
    }

    /**
     * Compte les pièces sur les 4 côtés (Haut, Bas, Gauche, Droite)
     */
    // Modification des paramètres de la méthode
    /**
     * @param Piece $piece
     * @return int
     */
    public function compterVoisins(int $x, int $y): int {
        $voisins = 0;
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];

        foreach ($directions as $d) {
            if ($this->getPieceA($x + $d[0], $y + $d[1]) !== null) {
                $voisins++;
            }
        }
        return $voisins;
    }

    /**
     * Vérifie si le joueur a encore au moins un représentant de chaque famille
     */
    /**
     * @param string $couleur
     * @return bool
     */
    public function familleRestante(string $couleur): bool {
        $familles = ['Caillou' => false, 'Papier' => false, 'Ciseau' => false];

        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur) {
                    $familles[get_class($p)] = true;
                }
            }
        }
        // Retourne faux s'il manque une famille
        return !in_array(false, $familles, true);
    }

    /**
     * Vérifie si une pièce spécifique peut bouger (voisins > 0)
     */
    // Modification des paramètres de la méthode
    /**
     * @param Piece $piece
     * @return bool
     */
    public function aDesMouvementsPossibles(int $x, int $y): bool {
        return $this->compterVoisins($x, $y) > 0;
    }

    /**
     * Vérifie si le joueur a au moins une pièce capable de bouger
     */
    /**
     * @param string $couleur
     * @return bool
     */
    public function peutEncoreJouer(string $couleur): bool {
        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur && $this->aDesMouvementsPossibles($x, $y)) {
                    return true;
                }
            }
        }
        return false;
    }

    // Changement des parametres (on donne directement la piece au lieu des coordonnées)
    /**
     * @param Piece $piece
     * @param int $x2
     * @param int $y2
     */
    public function deplacerPiece(int $x1, int $y1, int $x2, int $y2): void {
        $this->grille[$x2][$y2] = $piece;
        $this->grille[$x1][$y1] = null;
    }

    // nouvelle methode qui permet de verifier si la piece peut se deplacer sur une case donnée en parametre
    /**
     * @param Piece $piece
     * @param int $x2
     * @param int $y2
     * @return bool
     */
    public function verifierCase(int $x1, int $y1, int $x2, int $y2): bool {
        if($this->grille[$x2][$y2] != null || $this->getPieceA($x1, $y1)->peutCapturer($this->getPieceA($x2, $y2))) {
            return true;
        }

        $nbVoisins = compterVoisins($x1, $y1);
        $distX = abs($x2 - $x1);
        $distY = abs($y2 - $y1);
        if (!($distX <= $nbVoisins && $distY <= $nbVoisins)){
            return false;
        }

        if ($x1 == $x2 && $piece->y != $y2){
            return true;
        }
        if($y1 == $y2 && $x1 != $x2){
            return true;
        }
        if ($x2 == $x1 - $distX && $y2 ==  - $distX){
            return true;
        }
        if ($x2 == $x1 + $distX && $y2 == $y1 + $distX){
            return true;
        }
        if ($x2 == $x1 - $distX && $y2 == $y1 + $distX){
            return true;
        }
        if ($x2 == $x1 + $distX && $y2 == $y1 - $distX){
            return true;
        }
    }
}

// --- CLASSE JEU ---

/**
 * Moteur du jeu Capachi gérant les tours et les conditions de victoire.
 */
class Jeu {
    /** @var string */
    private string $joueurActuel;
    /** @var Plateau */
    private Plateau $plateau;

    /**
     * Initialise une nouvelle partie.
     */
    public function __construct() {
        $this->plateau = new Plateau();
        $this->joueurActuel = "Blanc";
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