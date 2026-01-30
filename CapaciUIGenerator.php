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
    public function pageVictoire(string $nomGagnant, array $plateauFinal): string {
        $html = "<h2 class='win-msg'>Félicitations $nomGagnant, vous avez gagné !</h2>";
        $html .= $this->genererPlateauStatique($plateauFinal);
        $html .= "<p><a href='index.php'>Rejouer une partie</a></p>";
        return $this->layout("Partie Terminée", $html);
    }

    /**
     * Méthode interne pour afficher le plateau (utilisée dans la victoire ou le jeu)
     */
    public function genererPlateauStatique(array $plateau): string {
        $html = "<table border='1' class='plateau-final'>";
        for ($y = 0; $y < count($plateau); $y++) {
            $html .= "<tr>";
            for ($x = 0; $x < count($plateau[$y]); $x++) {
                $html .= "<td>" . $this->convertirCase($x, $y, $plateau[$y][$x]) . "</td>";
            }
            $html .= "</tr>";
        }
        $html .= "</table>";
        return $html;
    }

    private function convertirCase($x, $y, $code): string {
        if (empty($code)) return $this->caseUI->genererCaseVide($x, $y);
        $types = ['f' => 'feuille', 'c' => 'ciseau', 'a' => 'caillou'];
        return $this->caseUI->genererCasePiece($x, $y, $types[$code[0]], $code[1]);
    }
}