<?php
require_once '../CapaciUIGenerator.php';

$generator = new CapaciUIGenerator();

// Données fictives pour le test
$plateauFinal = [
    ['fB', '', '', '', '', ''],
    ['', 'cR', '', '', '', ''],
    ['', '', '', '', '', ''],
    ['', '', '', '', '', ''],
    ['', '', '', '', '', ''],
    ['', '', '', '', '', ''],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Test Run 2 - CapaciUIGenerator</title>
    <link rel="stylesheet" href="../CSS/interface.css">
</head>
<body>

    <section>
        <div class="test-label">ÉTAT 1 : pageDebutTour('Alice', 'Rouge')</div>
        <?php echo $generator->pageDebutTour('Alice', 'Rouge'); ?>
    </section>

    <section>
        <div class="test-label">ÉTAT 2 : pageFinTour('Alice')</div>
        <?php echo $generator->pageFinTour('Alice'); ?>
    </section>

    <section>
        <div class="test-label">ÉTAT 3 : pageConfirmationDeplacement(0, 0, 1, 1)</div>
        <?php echo $generator->pageConfirmationDeplacement(0, 0, 1, 1); ?>
    </section>

    <section>
        <div class="test-label">ÉTAT 4 : pageVictoire('Alice', $plateauFinal)</div>
        <?php echo $generator->pageVictoire('Alice', $plateauFinal); ?>
    </section>

</body>
</html>