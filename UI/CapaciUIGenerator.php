<?php
require_once 'CaseCapaciUI.php';

class CapaciUIGenerator {
    private $caseUI;

    public function __construct() {
        $this->caseUI = new CaseCapaciUI();
    }

    /**
     * Méthode utilitaire pour encapsuler le contenu dans une structure HTML de base
     */
    private function layout(string $titre, string $contenu): string {
        return "
        <div class='game-container'>
            <h1>$titre</h1>
            <div class='content'>$contenu</div>
        </div>";
    }

    /**
     * Page Login : Identification du joueur
     */
    public function pageLogin(): string {
        $html = "<form method='POST' action='action.php'>";
        $html .= "<input type='text' name='pseudo' id='pseudo' required></br>";
        $html .= "<button name='action' value='login'>S'identifier</button>";
        $html .= "</form>";
        return $this->layout("Identification", $html);
    }

    /**
     * Page 1 : Début du tour
     */
    public function pageDebutTour(string $nomJoueur, string $couleur): string {
        $html = "<p>C'est à votre tour, <strong>$nomJoueur</strong> ($couleur).</p>";
        $html .= "<form method='POST'><button name='action' value='commencer'>Commencer mon tour</button></form>";
        return $this->layout("Début du tour", $html);
    }

    /**
     * Page 2 : Fin du tour
     */
    public function pageFinTour(string $nomJoueur): string {
        $html = "<p>Actions terminées. Veuillez passer la main.</p>";
        $html .= "<form method='POST'><button name='action' value='terminer'>Finir le tour de $nomJoueur</button></form>";
        return $this->layout("Fin du tour", $html);
    }

    /**
     * Page 3 : Confirmation du déplacement
     * Affiche le plateau avec la pièce sélectionnée et les destinations possibles
     */
    public function pageConfirmationDeplacement(int $xInit, int $yInit, int $xDest, int $yDest): string {
        $html = "<p>Confirmez-vous le déplacement de la pièce de <strong>($xInit, $yInit)</strong> vers <strong>($xDest, $yDest)</strong> ?</p>";
        $html .= "<form method='POST'>
                    <input type='hidden' name='depart' value='$xInit-$yInit'>
                    <input type='hidden' name='arrivee' value='$xDest-$yDest'>
                    <button name='confirmer' value='oui' style='background-color: green; color: white;'>Confirmer</button>
                    <button name='confirmer' value='non' style='background-color: red; color: white;'>Annuler</button>
                  </form>";
        return $this->layout("Confirmation", $html);
    }

    /**
     * Page 4 : Victoire
     */
    public function pageVictoire(string $nomGagnant, Plateau $plateau): string {
        $html = "<h2 class='win-msg'>Félicitations $nomGagnant, vous avez gagné !</h2>";
        $html .= $this->genererPlateauDynamique($plateau);
        $html .= "<p>
                    <a class='btn-rejouer' href='reset.php'>
                        REJOUER UNE PARTIE
                    </a>
                </p>";
                
        return $this->layout("Partie Terminée", $html);
    }

    /**
     * Génère le HTML du plateau 6x6 basé sur l'état actuel de l'objet Plateau
     */
    public function genererPlateauDynamique(Plateau $plateau, ?array $selectedCoord = null): string {
        $html = "<table border='3' class='plateau-jeu'>";
        for ($y = 0; $y < 6; $y++) {
            $html .= "<tr>";
            for ($x = 0; $x < 6; $x++) {
                $piece = $plateau->getPieceA($x, $y);
                
                // On vérifie si cette case est celle sélectionnée
                $is_selected = ($selectedCoord && $selectedCoord['x'] == $x && $selectedCoord['y'] == $y) ? "style='border: 4px solid yellow;'" : "";
                
                $html .= "<td $is_selected>" . $this->convertirCase($x, $y, $piece) . "</td>";
            }
            $html .= "</tr>";
        }
        $html .= "</table>";
        return $html;
    }

    private function convertirCase($x, $y, $piece): string {
        if ($piece === null) {
            return $this->caseUI->genererCaseVide($x, $y);
        }
        
        // On récupère dynamiquement le type de la classe (Feuille, Caillou, Ciseau)
        $type = strtolower(get_class($piece)); 
        $couleur = $piece->getCouleur();
        
        return $this->caseUI->genererCasePiece($x, $y, $type, $couleur);
    }
}