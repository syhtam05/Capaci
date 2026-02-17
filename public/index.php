<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use App\PDOCapaci;

// On récupère les données nécessaires depuis la session (initialisée dans config.php)
$partie = $_SESSION['partie'];
$etat = $partie->getEtatPartie();
$erreur = $_SESSION['erreur'] ?? null;
unset($_SESSION['erreur']); // On efface l'erreur après l'avoir récupérée
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Capaci Game</title>
    <link rel="stylesheet" href="CSS/interface.css">
</head>
<body>

    <div class="game-wrapper">
        
        <?php if ($erreur): ?>
            <div class="error" style="color: red; background: #ffdada; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($erreur); ?>
            </div>
        <?php endif; ?>

        <?php

        // vérification : si on a pas de pseudo, redirection vers l'état login
        if ($partie->getPseudoActuel() === '') {
            $etat = "Login";
            $partie->setEtatPartie("Login");
        }

        switch ($etat) {

            case "Login":
                echo $ui->pageLogin();
                break;

            case "Home":
                $pdo = PDOCapaci::getInstance();
                $pseudo = $partie->getPseudoActuel();

                // Récupération des données depuis la base de données
                $mesParties = $pdo->getPartiesJoueur($pseudo);
                $enAttente  = $pdo->getPartiesEnAttente($pseudo);

                // Affichage via le générateur d'UI
                echo $ui->pageHome($pseudo, $mesParties, $enAttente);
                break;
            
            case "consulterTerminees":
                $pdo = PDOCapaci::getInstance();
                $terminees  = $pdo->getPartiesTerminees();

                echo $ui->pageConsulterPartiesFinis($terminees);
                break;

            case "ChoixPiece":
                echo "<div class='info-tour'><h2>Joueur " . $partie->getJoueurActuel() . " : Sélectionnez une pièce</h2></div>";
                echo "<form action='action.php' method='POST'>";
                echo $ui->genererPlateauDynamique($partie->getPlateau());
                echo "</form>";
                break;

            case "ChoixEmplacement":
                $sel = $_SESSION['selected_piece'];
                $portee = $partie->getPlateau()->compterVoisins($sel['x'], $sel['y']);
                
                echo "<div class='info-tour'>";
                echo "<h2>Étape 2 : Où déplacer la pièce en (" . $sel['x'] . "," . $sel['y'] . ") ?</h2>";
                echo "<p>Portée autorisée : <strong>$portee case(s)</strong></p>";
                
                // Formulaire séparé pour le bouton annuler
                echo "<form action='action.php' method='POST'>
                        <button name='action' value='annuler_selection' class='btn-cancel'>
                            ← Choisir une autre pièce
                        </button>
                    </form>";
                echo "</div>";

                // Formulaire pour le clic de destination sur le plateau
                echo "<form action='action.php' method='POST'>";
                echo $ui->genererPlateauDynamique($partie->getPlateau(), $sel);
                echo "</form>";
                break;

            case "ConfChoix":
                $dep = $_SESSION['selected_piece'];
                $dest = $_SESSION['destination'];
                echo "<div class='info-tour'>";
                echo "<h2>Confirmer le mouvement ?</h2>";
                echo "<p>De (" . $dep['x'] . "," . $dep['y'] . ") vers <strong>(" . $dest['x'] . "," . $dest['y'] . ")</strong></p>";
                
                echo "<form action='action.php' method='POST'>
                        <button name='action' value='valider_deplacement' class='btn-confirm' style='background: green; color: white;'>OUI - Valider</button>
                        <button name='action' value='annuler_deplacement' class='btn-cancel' style='background: red; color: white;'>NON - Annuler</button>
                      </form>";
                echo "</div>";
                
                // Affichage statique du plateau pour la confirmation
                echo $ui->genererPlateauDynamique($partie->getPlateau());
                break;

            case "Victoire":
                echo $ui->pageVictoire($partie->getJoueurActuel(), $partie->getPlateau());
                break;

            default:
                echo "<form action='action.php' method='POST'>";
                echo $ui->pageHome($partie->getPseudoActuel());
                echo "</form>";
                break;
        }
        ?>
    </div>

</body>
</html>