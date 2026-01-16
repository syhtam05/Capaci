<?php

// --- CLASSES DE PIÈCES ---

/**
 * Classe de base représentant une pièce du jeu Capachi.
 */
abstract class Piece {
    /** @var int Position horizontale */
    public int $x;
    /** @var int Position verticale */
    public int $y;
    /** @var string "Noir" ou "Blanc" */
    public string $couleur; // "Noir" ou "Blanc"

    /**
     * @param int $x
     * @param int $y
     * @param string $couleur
     */
    public function __construct(int $x, int $y, string $couleur) {
        $this->x = $x;
        $this->y = $y;
        $this->couleur = $couleur;
    }

    /**
     * Méthode abstraite pour définir qui bat qui
     */
    abstract public function peutCapturer(Piece $cible): bool;
}

/**
 * Spécialisation pour la famille Caillou.
 */
class Caillou extends Piece {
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
     * @param Piece $piece
     */
    public function ajouterPiece(Piece $piece): void {
        $this->grille[$piece->x][$piece->y] = $piece;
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
    public function compterVoisins(Piece $piece): int {
        $voisins = 0;
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];

        foreach ($directions as $d) {
            if ($this->getPieceA($piece->x + $d[0], $piece->y + $d[1]) !== null) {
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
                if ($p && $p->couleur === $couleur) {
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
    public function aDesMouvementsPossibles(Piece $piece): bool {
        return $this->compterVoisins($piece) > 0;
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
                if ($p && $p->couleur === $couleur && $this->aDesMouvementsPossibles($p)) {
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
    public function deplacerPiece(Piece $piece, int $x2, int $y2): void {
        $piece->x = $x2;
        $piece->y = $y2;
        $this->grille[$x2][$y2] = $piece;
        $this->grille[$piece->x][$piece->y] = null;
    }

    // nouvelle methode qui permet de verifier si la piece peut se deplacer sur une case donnée en parametre
    /**
     * @param Piece $piece
     * @param int $x2
     * @param int $y2
     * @return bool
     */
    public function verifierCase(Piece $piece, int $x2, int $y2): bool {
        if(grille[$x2][$y2] != null || $piece->peutCapturer(this->getPieceA($x2, $y2))) {
            return true;
        }

        $nbVoisins = compterVoisins($piece);
        $distX = abs($x2 - $piece->$x);
        $distY = abs($y2 - $piece->$y);
        if (!($distX <= $nbVoisins && $distY <= $nbVoisins)){
            return false;
        }

        if ($piece->x == $x2 && $piece->y != $y2){
            return true;
        }
        if($piece->y == $y2 && $piece->x != $x2){
            return true;
        }
        if ($x2 == $piece->x - $distX && $y2 == $piece->y - $distX){
            return true;
        }
        if ($x2 == $piece->x + $distX && $y2 == $piece->y + $distX){
            return true;
        }
        if ($x2 == $piece->x - $distX && $y2 == $piece->y + $distX){
            return true;
        }
        if ($x2 == $piece->x + $distX && $y2 == $piece->y - $distX){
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
        $this->plateau->ajouterPiece(new Papier(0, 0, "Blanc"));
        $this->plateau->ajouterPiece(new Caillou(0, 1, "Blanc"));
        $this->plateau->ajouterPiece(new Ciseau(0, 2, "Blanc"));
        $this->plateau->ajouterPiece(new Caillou(0, 3, "Noir"));
        $this->plateau->ajouterPiece(new Papier(0, 4, "Noir"));
        $this->plateau->ajouterPiece(new Ciseau(0, 5, "Noir"));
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
}
?>