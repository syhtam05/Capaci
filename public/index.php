<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use App\PDOCapaci;

// On récupère les données depuis la session
$partie = $_SESSION['partie'] ?? null;
$idPartie = $_SESSION['id_partie'] ?? null;
$erreur = $_SESSION['erreur'] ?? null;
unset($_SESSION['erreur']); 

$pdo = PDOCapaci::getInstance();

// --- SYNCHRONISATION INTELLIGENTE ---
if ($idPartie && $partie) {
    $dataDB = $pdo->getPartieById($idPartie);
    
    if ($dataDB) {
        $monPseudo = $_SESSION['pseudo'] ?? '';
        $maCouleur = ($monPseudo === $dataDB['joueur1']) ? "Bleu" : "Rouge";
        
        // On ne recharge la DB que si :
        // 1. Ce n'est pas mon tour (pour voir si l'adversaire a fini de jouer)
        // 2. OU on est encore en salle d'attente
        // Cela permet de NE PAS écraser la session quand on est en train de sélectionner une pièce
        if ($partie->getJoueurActuel() !== $maCouleur || $partie->getEtatPartie() === "AttenteJoueur") {
            $donnees = json_decode($dataDB['plateauJSON'], true);
            if ($donnees) {
                $partie->chargerDepuisTableau($donnees);
                $_SESSION['partie'] = $partie; 
            }
        }
    }
}

// Détermination de l'état pour l'affichage
if (!$partie || $partie->getPseudoActuel() === '') {
    $etat = "Login";
} else {
    $etat = $partie->getEtatPartie();
}

// 2. Logique d'attente du Joueur 2
if ($etat === "AttenteJoueur" && $idPartie) {
    $data = $pdo->getPartieById($idPartie);
    if (!empty($data['joueur2'])) {
        $partie->setEtatPartie("ChoixPiece");
        $etat = "ChoixPiece";
        $_SESSION['partie'] = $partie;
    }
}

// 3. Infos joueurs et Refresh Auto
$infosJoueurHtml = "";
if ($idPartie && !in_array($etat, ["Login", "Home", "AttenteJoueur"])) {
    $data = $pdo->getPartieById($idPartie);
    $monPseudo = $_SESSION['pseudo'] ?? '';
    $maCouleur = ($monPseudo === $data['joueur1']) ? "Bleu" : "Rouge";
    $cEstMonTour = ($partie->getJoueurActuel() === $maCouleur);
    
    $infosJoueurHtml = "
        <div class='player-status-bar'>
            Vous jouez les : <strong class='color-" . strtolower($maCouleur) . "'>$maCouleur</strong> | 
            Tour actuel : <strong>" . $partie->getJoueurActuel() . "</strong><br>
            " . ($cEstMonTour 
                ? "<span class='votre-tour'>C'est à VOUS de jouer !</span>" 
                : "<span class='attente'>En attente du coup de l'adversaire...</span>") . "
        </div>";

    // Si ce n'est pas mon tour, on rafraîchit pour détecter le coup adverse
    if (!$cEstMonTour && $etat !== "Victoire") {
        header("Refresh: 4"); 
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
        .attente { color: #f39c12; font-style: italic; }
        .waiting-room { text-align: center; padding: 50px; }
        .loader { border: 8px solid #f3f3f3; border-top: 8px solid #3498db; border-radius: 50%; width: 50px; height: 50px; animation: spin 2s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .plateau-disabled { opacity: 0.7; pointer-events: none; }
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
        // On vérifie si le joueur a le droit de cliquer sur le plateau
        $maCouleur = (isset($_SESSION['pseudo']) && isset($data) && $_SESSION['pseudo'] === $data['joueur1']) ? "Bleu" : "Rouge";
        $peutJouer = ($partie && $partie->getJoueurActuel() === $maCouleur);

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
                echo "<div class='" . ($peutJouer ? "" : "plateau-disabled") . "'>";
                echo "<form action='action.php' method='POST'>";
                echo "<input type='hidden' name='id_partie' value='$idPartie'>";
                echo $ui->genererPlateauDynamique($partie->getPlateau());
                echo "</form></div>";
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
                echo "<input type='hidden' name='id_partie' value='$idPartie'>";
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
                        <input type='hidden' name='id_partie' value='$idPartie'>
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
                header("Location: action.php?action=Retour");
                exit();
        }
        ?>
    </div>

</body>
</html>