<?php
require_once 'CapaciUIGenerator.php';

// --- ANALYSE DE LA PERSISTENCE DES DONNÉES ---
/*
 * Pour transformer ce prototype en jeu réel, nous aurons besoin de :
 * 1. $_SESSION['plateau'] : Un tableau 2D stockant l'état actuel des pièces.
 * 2. $_SESSION['joueur_actif'] : Pour savoir si c'est au tour du Bleu ou du Rouge.
 * 3. $_SESSION['etape'] : Pour savoir si on attend une sélection ou une confirmation.
 * 4. $_SESSION['selection'] : Stocke les coordonnées [x, y] de la pièce choisie.
 *
 * Le flux logique : 
 * Saisie (Bouton Case) -> Traitement (Vérifier validité) -> Mise à jour Session -> Affichage.
 */

$generator = new CapaciUIGenerator();
$message_log = "";

// 1. TRAITEMENT DES DONNÉES TRANSMISES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Cas A : Sélection d'une case sur le plateau
    if (isset($_POST['coord'])) {
        $coords = explode('-', $_POST['coord']);
        $x = $coords[0];
        $y = $coords[1];
        
        $message_log = "Analyse : Le joueur a cliqué sur la case [$x, $y].<br>";
        $message_log .= "Traitement futur : Vérifier si la case contient une pièce appartenant au joueur actif.";
    }

    // Cas B : Confirmation du déplacement
    if (isset($_POST['confirmer'])) {
        $reponse = $_POST['confirmer']; // 'oui' ou 'non'
        $depart = $_POST['depart'] ?? 'N/A';
        $arrivee = $_POST['arrivee'] ?? 'N/A';

        if ($reponse === 'oui') {
            $message_log = "Action : Déplacement validé de $depart vers $arrivee.<br>";
            $message_log .= "Traitement futur : Mettre à jour la base de données ou la session, puis vérifier la victoire.";
        } else {
            $message_log = "Action : Déplacement annulé.<br>";
            $message_log .= "Traitement futur : Revenir à l'état de sélection sans modifier le plateau.";
        }
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Run 3 - Gestion des Formulaires</title>
    <link rel="stylesheet" href="CSS/interface.css">
    <style>
        .debug-panel { 
            background: #fdf6e3; border: 2px dashed #b58900; 
            padding: 15px; margin-bottom: 20px; font-family: monospace; 
        }
        .section-demo { border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>

    <h1>Analyseur de Formulaires Capaci</h1>

    <?php if ($message_log !== ""): ?>
        <div class="debug-panel">
            <strong>Données reçues :</strong><br>
            <?php echo $message_log; ?>
        </div>
    <?php endif; ?>

    <div class="section-demo">
        <h2>Simulations d'Interface</h2>
        
        <h3>1. Test de sélection (Plateau)</h3>
        <p>Cliquez sur une case pour envoyer ses coordonnées via POST :</p>
        <form method="POST">
            <?php 
                // Simulation d'un petit plateau 3x3 pour le test
                $testPlateau = [
                    ['fB', '', 'cR'],
                    ['', 'aB', ''],
                    ['fR', '', '']
                ];
                echo $generator->genererPlateauStatique($testPlateau); 
            ?>
        </form>

        <hr>

        <h3>2. Test de confirmation</h3>
        <p>Simulation du passage à l'écran de confirmation :</p>
        <?php 
            // On simule une pièce déplacée de 0-0 à 1-1
            echo $generator->pageConfirmationDeplacement(0, 0, 1, 1); 
        ?>
    </div>

</body>
</html>