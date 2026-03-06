<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use App\PDOCapaci;

// On récupère les données depuis la session
$partie = $_SESSION['partie'] ?? null;
$idPartie = $_SESSION['id_partie'] ?? null;
$erreur = $_SESSION['erreur'] ?? null;
unset($_SESSION['erreur']); // On efface l'erreur après l'avoir récupérée

$pdo = PDOCapaci::getInstance();

// 1. Vérification de sécurité : si pas de pseudo, retour au Login
if (!$partie || $partie->getPseudoActuel() === '') {
    $etat = "Login";
} else {
    $etat = $partie->getEtatPartie();
}

// 2. Logique d'attente du Joueur 2
if ($etat === "AttenteJoueur" && $idPartie) {
    $data = $pdo->getPartieById($idPartie);
    if (!empty($data['joueur2'])) {
        // Le J2 est arrivé ! On passe au jeu.
        $partie->setEtatPartie("ChoixPiece");
        $etat = "ChoixPiece";
        $_SESSION['partie'] = $partie;
    }
}

// 3. Déterminer les infos du joueur local pour l'affichage
$infosJoueurHtml = "";
if ($idPartie && !in_array($etat, ["Login", "Home", "AttenteJoueur"])) {
    $data = $pdo->getPartieById($idPartie);
    $monPseudo = $_SESSION['pseudo'];
    $maCouleur = ($monPseudo === $data['joueur1']) ? "Bleu" : "Rouge";
    $cEstMonTour = ($partie->getJoueurActuel() === $maCouleur);
    
    $infosJoueurHtml = "
        <div class='player-status-bar'>
            Vous jouez les : <strong class='color-" . strtolower($maCouleur) . "'>$maCouleur</strong> | 
            Tour actuel : <strong>" . $partie->getJoueurActuel() . "</strong><br>
            " . ($cEstMonTour ? "<span class='votre-tour'>C'est à VOUS de jouer !</span>" : "<span class='attente'>En attente du coup de l'adversaire...</span>") . "
        </div>";

    // Si ce n'est pas mon tour, on rafraîchit pour voir si l'autre a joué
    if (!$cEstMonTour && $etat !== "Victoire") {
        header("Refresh: 5"); 
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Capaci Game</title>
    <link rel="stylesheet" href="CSS/interface.css">
    <style>
        .color-bleu { color: blue; }
        .color-rouge { color: red; }
        .votre-tour { color: green; font-weight: bold; }
        .waiting-room { text-align: center; padding: 50px; }
        .loader { border: 8px solid #f3f3f3; border-top: 8px solid #3498db; border-radius: 50%; width: 50px; height: 50px; animation: spin 2s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <div class="game-wrapper">
        
        <?php if ($erreur): ?>
            <div class="error" style="color: red; background: #ffdada; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($erreur); ?>
            </div>
        <?php endif; ?>

        <?php echo $infosJoueurHtml; ?>

        <?php
        switch ($etat) {

            case "Login":
                echo $ui->pageLogin();
                break;

            case "Home":
                $pseudo = $_SESSION['pseudo'] ?? '';
                $mesParties = $pdo->getPartiesJoueur($pseudo);
                $enAttente  = $pdo->getPartiesEnAttente($pseudo);
                echo $ui->pageHome($pseudo, $mesParties, $enAttente);
                break;

            case "AttenteJoueur":
                echo "
                <div class='waiting-room'>
                    <h2>En attente d'un adversaire...</h2>
                    <p>Partie n°$idPartie : Patientez pendant qu'un second joueur rejoint.</p>
                    <div class='loader'></div>
                    <form action='action.php' method='POST'>
                        <button name='action' value='Retour' class='btn-cancel'>Annuler et quitter</button>
                    </form>
                    <script>setTimeout(function(){ location.reload(); }, 3000);</script>
                </div>";
                break;
            
            case "consulterTerminees":
                $terminees = $pdo->getPartiesTerminees();
                echo $ui->pageConsulterPartiesFinis($terminees);
                break;

            case "ChoixPiece":
                echo "<div class='info-tour'><h2>Sélectionnez une pièce</h2></div>";
                echo "<form action='action.php' method='POST'>";
                echo $ui->genererPlateauDynamique($partie->getPlateau());
                echo "</form>";
                break;

            case "ChoixEmplacement":
                $sel = $_SESSION['selected_piece'];
                $portee = $partie->getPlateau()->compterVoisins($sel['x'], $sel['y']);
                
                echo "<div class='info-tour'>";
                echo "<h2>Où déplacer la pièce en (" . $sel['x'] . "," . $sel['y'] . ") ?</h2>";
                echo "<p>Portée autorisée : <strong>$portee case(s)</strong></p>";
                echo "<form action='action.php' method='POST'>
                        <button name='action' value='annuler_selection' class='btn-cancel'>← Annuler la sélection</button>
                      </form>";
                echo "</div>";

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
                        <button name='action' value='valider_deplacement' class='btn-confirm' style='background: green; color: white; padding: 10px;'>OUI - Valider</button>
                        <button name='action' value='annuler_deplacement' class='btn-cancel' style='background: red; color: white; padding: 10px;'>NON - Annuler</button>
                      </form>";
                echo "</div>";
                echo $ui->genererPlateauDynamique($partie->getPlateau());
                break;

            case "Victoire":
                echo $ui->pageVictoire($partie->getJoueurActuel(), $partie->getPlateau());
                break;

            default:
                // Fallback vers Home
                header("Location: action.php?action=Retour");
                exit();
        }
        ?>
    </div>

</body>
</html>