<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= NOM_SITE ?></title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px 8px; }
    </style>
</head>
<body>
    <h1><?= NOM_SITE ?></h1>
    <table>
        <thead>
            <tr>
                <th>Film</th>
                <th>Durée (min)</th>
                <th>Prix de base (€)</th>
                <th>Âge minimum</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($films as $film): ?>
                <?php
                if ($film['age'] === 0) {
                    $ageReq = 'Tout public';
                } else {
                    $ageReq = "Interdit aux moins de {$film['age']} ans";
                }
                ?>
                <tr>
                    <td><?= htmlspecialchars($film['titre']) ?></td>
                    <td><?= formatDuree($film['duree']) ?></td>
                    <td><?= $film['prix'] ?></td>
                    <td><?= $film['age'] . ' : ' . $ageReq ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Page générée par PHP <?= PHP_VERSION ?></p>
    <p class="pied">&copy; <?= date('Y') ?> - <?= NOM_SITE ?></p>
</body>
</html>