<?php
namespace App\UI;

use App\Plateau\Plateau;
use App\PDOCapaci;

class CapaciUIGenerator {
    private $caseUI;

    public function __construct() {
        $this->caseUI = new CaseCapaciUI();
    }

    public function layout(string $titre, string $contenu): string {
        return "
        <div class='game-container'>
            <h1>$titre</h1>
            <div class='content'>$contenu</div>
        </div>";
    }

    public function pageLogin(): string {
        $html = "<form method='POST' action='action.php'>";
        $html .= "<input type='text' name='pseudo' id='pseudo' required></br>";
        $html .= "<button name='action' value='login'>S'identifier</button>";
        $html .= "</form>";
        return $this->layout("Identification", $html);
    }

    public function pageHome(string $pseudo, array $mesParties, array $enAttente): string {
        $html = "<div class='lobby-container'>";
        $html .= "<h1>Salle de Jeu</h1>";
        $html .= "<p>Bienvenue, <strong>" . htmlspecialchars($pseudo) . "</strong></p>";

        $html .= "<section class='create-section'>
                    <form method='POST' action='action.php'>
                        <button name='action' value='creerPartie' class='btn-create'>+ Créer une nouvelle partie</button>
                    </form>
                </section>";

        $html .= "<h2>Mes Parties en cours</h2>";
        $html .= "<div class='grid-parties'>";
        if (empty($mesParties)) {
            $html .= "<p class='empty'>Vous n'avez aucune partie active.</p>";
        } else {
            foreach ($mesParties as $p) {
                $adversaire = ($p['joueur1'] === $pseudo) ? ($p['joueur2'] ?? "<i>En attente</i>") : $p['joueur1'];
                $c_est_mon_tour = ($p['joueurActuel'] === ($p['joueur1'] === $pseudo ? "Bleu" : "Rouge"));
                $status = $c_est_mon_tour ? "<span class='turn-me'>À VOUS</span>" : "<span class='turn-adv'>Adversaire</span>";
                
                $html .= "<div class='card-partie'>
                            <span>vs <strong>$adversaire</strong></span> | $status
                            <form method='POST' action='action.php' style='display:inline;'>
                                <input type='hidden' name='id_partie' value='{$p['id']}'>
                                <button name='action' value='reprendrePartie'>Entrer</button>
                            </form>
                        </div>";
            }
        }
        $html .= "</div>";

        $html .= "<h2>Parties à rejoindre</h2>";
        $html .= "<ul class='list-rejoindre'>";
        if (empty($enAttente)) {
            $html .= "<li class='empty'>Aucun joueur n'attend d'adversaire.</li>";
        } else {
            foreach ($enAttente as $p) {
                $html .= "<li>
                            Partie de <strong>{$p['joueur1']}</strong>
                            <form method='POST' action='action.php' style='display:inline;'>
                                <input type='hidden' name='id_partie' value='{$p['id']}'>
                                <button name='action' value='rejoindrePartie' class='btn-join'>Rejoindre</button>
                            </form>
                        </li>";
            }
        }
        $html .= "</ul>";

        $html .= "<hr><div class='footer-lobby'>
                    <form method='POST' action='action.php'>
                        <button name='action' value='consulterTerminees'>Archives des parties</button>
                        <button name='action' value='deconnexion' class='btn-logout'>Quitter la session</button>
                    </form>
                </div>";
        
        $html .= "</div>";
        return $this->layout("Accueil", $html);
    }

    public function pageConsulterPartiesFinis(array $terminees) {
        $html = "<ul>";
        foreach ($terminees as $p) {
            $html .= "<li>
                            Partie de <strong>{$p['joueur1']}</strong>
                            <form method='POST' action='action.php' style='display:inline;'>
                                <input type='hidden' name='id_partie' value='{$p['id']}'>
                                <button name='action' value='voirPartieFini' class='btn-join'>Rejoindre</button>
                            </form>
                        </li>";
        }

        $html .= "<form method='POST' action='action.php'>
                    <button name='action' value='Retour'>Retour</button>
                </form>";
        return $this->layout("Parties Terminées", $html);
    }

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

    public function genererPlateauDynamique(Plateau $plateau, ?array $selectedCoord = null): string {
        $html = "<table border='3' class='plateau-jeu'>";
        for ($y = 0; $y < 6; $y++) {
            $html .= "<tr>";
            for ($x = 0; $x < 6; $x++) {
                $piece = $plateau->getPieceA($x, $y);
                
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
        
        $type = strtolower((new \ReflectionClass($piece))->getShortName()); 
        $couleurPiece = $piece->getCouleur();
        
        $partie = $_SESSION['partie'];
        $idPartie = $_SESSION['id_partie'];
        $etat = $partie->getEtatPartie();
        
        $pdo = \App\PDOCapaci::getInstance();
        $dataPartie = $pdo->getPartieById($idPartie);
        
        $monPseudo = $_SESSION['pseudo'] ?? '';
        
        $maCouleur = "";
        if ($monPseudo === ($dataPartie['joueur1'] ?? '')) {
            $maCouleur = "Bleu";
        } elseif ($monPseudo === ($dataPartie['joueur2'] ?? '')) {
            $maCouleur = "Rouge";
        }

        $estMonTour = ($partie->getJoueurActuel() === $maCouleur);
        $estMaPiece = ($couleurPiece === $maCouleur);
        
        $disabled = "disabled";

        if ($estMonTour) {
            if ($etat === "ChoixPiece") {
                if ($estMaPiece) {
                    $disabled = "";
                }
            } 
            elseif ($etat === "ChoixEmplacement") {
                if (!$estMaPiece) {
                    $disabled = "";
                }
            }
        }
        
        return $this->caseUI->genererCasePiece($x, $y, $type, $couleurPiece, $disabled);
    }
}